<?php

namespace Deployer;

use DateTimeImmutable;
use DateTimeZone;
use Deployer\Exception\GracefulShutdownException;
use Preinsext\Support\Deploy\DeploymentLogWriter;
use Preinsext\Support\Deploy\DeploymentTagPolicy;
use Preinsext\Support\Deploy\DeploymentVersionGenerator;
use RuntimeException;
use Throwable;

function writeDeploymentLog(string $result, string $detail): void
{
    $environment = has('stage') ? get('stage') : currentHost()->getAlias();
    $writer = new DeploymentLogWriter(parse('{{deployment_log_path}}'));
    $path = $writer->write($environment, new DateTimeImmutable(), $result, $detail);

    writeln("Historial de despliegue actualizado: {$path}");
}

function createRemoteDeploymentBackup(bool $required): ?string
{
    $deployPath = parse('{{deploy_path}}');
    $backupPath = parse('{{backup_path}}');
    $backupFile = $backupPath . '/' . get('application') . '-' . date('Ymd-His') . '.tar.gz';

    if (!test('[ -d ' . escapeshellarg($deployPath) . ' ]')) {
        if ($required) {
            throw error("No existe deploy_path para crear el backup: {$deployPath}");
        }

        writeln('<comment>No existe deploy_path; se omite backup.</comment>');
        return null;
    }

    $hasContent = test('[ -n "$(find ' . escapeshellarg($deployPath)
        . ' -mindepth 1 -maxdepth 1 -print -quit)" ]');
    if (!$hasContent) {
        if ($required) {
            throw error("deploy_path esta vacio; no hay contenido que respaldar: {$deployPath}");
        }

        writeln('<comment>deploy_path esta vacio; se omite backup.</comment>');
        return null;
    }

    run('mkdir -p ' . escapeshellarg($backupPath));
    run('tar -czf ' . escapeshellarg($backupFile) . ' -C ' . escapeshellarg($deployPath) . ' .');

    return $backupFile;
}

function restoreRemoteDeploymentBackup(string $backupFile): void
{
    $deployPath = parse('{{deploy_path}}');

    if (!test('[ -f ' . escapeshellarg($backupFile) . ' ]')) {
        throw error("No existe el backup remoto que se debe restaurar: {$backupFile}");
    }

    run('mkdir -p ' . escapeshellarg($deployPath));
    run('find ' . escapeshellarg($deployPath) . ' -mindepth 1 -maxdepth 1 -exec rm -rf {} +');
    run('tar -xzf ' . escapeshellarg($backupFile) . ' -C ' . escapeshellarg($deployPath));
}

// --------------------------------------------
// Flujo
// --------------------------------------------
desc('Genera VERSION.json antes de subir el codigo');
task('deploy:update_version', function () {
    $localPath = rtrim(parse('{{local_path}}'), '/\\');
    $versionFile = parse('{{deployment_version_file}}');
    $versionPath = $localPath . DIRECTORY_SEPARATOR . $versionFile;
    $timezone = parse('{{deployment_version_timezone}}');
    $git = 'git -C ' . escapeshellarg($localPath) . ' ';

    $commitHash = trim(runLocally($git . 'rev-parse HEAD'));
    $commitMessage = trim(runLocally($git . 'log -1 --pretty=%B'));
    $nameStatus = runLocally($git . 'diff-tree --root --no-commit-id --name-status -r HEAD');
    $metadata = DeploymentVersionGenerator::now(
        $timezone,
        $commitHash,
        $commitMessage,
        DeploymentVersionGenerator::parseNameStatus($nameStatus)
    );

    if (file_put_contents($versionPath, $metadata, LOCK_EX) === false) {
        throw new RuntimeException("No se pudo escribir el fichero de version: {$versionPath}");
    }

    $versionData = json_decode($metadata, true);
    if (!is_array($versionData) || !isset($versionData['version'])) {
        throw new RuntimeException('No se pudo leer la version generada.');
    }

    set('deploy_version', (string) $versionData['version']);
    writeln('Version de despliegue actualizada: ' . $versionData['version']);
});

desc('Valida herramientas remotas basicas');
task('deploy:validate', function () 
{
    $host = currentHost()->getAlias();

    writeln("---------------------------------------");
    writeln("ALIAS DEL SERVIDOR REMOTO: {$host}");
    writeln("---------------------------------------");

    run('{{bin/php}} -v');
    run('{{bin/composer}} --version');
    run('command -v tar >/dev/null');
});

desc('Crea backup comprimido del codigo remoto actual');
task('deploy:backup', function () 
{
    $backupFile = createRemoteDeploymentBackup(false);
    if ($backupFile !== null) {
        set('deployment_backup_file', $backupFile);
        writeln("Backup remoto creado: {$backupFile}");
    }
});

desc('Valida que deploy_path sea seguro');
task('deploy:validate_path', function () {
    $deployPath = parse('{{deploy_path}}');

    if ($deployPath === '' || $deployPath === '/' || $deployPath === '.' || $deployPath === '..') {
        throw error("deploy_path inseguro: {$deployPath}");
    }
    writeln("deploy_path seguro: {$deployPath}");
});

desc('Limpia carpeta destino remota');
task('deploy:clean_remote', function () {
    $deployPath = parse('{{deploy_path}}');

    if (!get('clean_remote_src_before_upload')) {
        writeln('<comment>clean_remote_src_before_upload desactivado; se omite limpieza remota.</comment>');
        return;
    }

    run('mkdir -p ' . escapeshellarg($deployPath));
    run('find ' . escapeshellarg($deployPath) . ' -mindepth 1 -maxdepth 1 -exec rm -rf {} +');
});

desc('Copia el codigo local al destino remoto por SSH');
task('deploy:upload_code', function () {
    $host = currentHost();
    $localPath = rtrim((string) get('deploy_source_path', parse('{{local_path}}')), '/\\');
    $deployPath = parse('{{deploy_path}}');
    $excludeArgs = '';
    $uploadExcludes = get('deploy_upload_excludes');

    writeln("<comment>copiando : $localPath</comment>");

    if (currentHost()->getAlias() === 'produccion') {
        $uploadExcludes = array_merge($uploadExcludes, get('deploy_upload_excludes_produccion'));
    }

    foreach ($uploadExcludes as $exclude) {
        $excludeArgs .= ' --exclude=' . escapeshellarg($exclude);
    }

    $remoteCommand = escapeshellarg(
        'mkdir -p ' . escapeshellarg($deployPath) . ' && tar -xzf - -C ' . escapeshellarg($deployPath)
    );

    runLocally(sprintf(
        'tar%s -czf - -C %s . | ssh %s %s %s',
        $excludeArgs,
        escapeshellarg($localPath),
        $host->connectionOptionsString(),
        escapeshellarg($host->connectionString()),
        $remoteCommand
    ));
});

desc('Instala dependencias Composer en remoto');
task('deploy:composer_install', function () {
    $deployPath = parse('{{deploy_path}}');
    $composer = parse('{{bin/composer}}');
    $options = parse('{{composer_install_options}}');
    $composerPath = $deployPath;

    if (!test('[ -f ' . escapeshellarg($composerPath . '/composer.json') . ' ]')) {
        $nestedComposerPath = $deployPath . '/src';
        if (test('[ -f ' . escapeshellarg($nestedComposerPath . '/composer.json') . ' ]')) {
            $composerPath = $nestedComposerPath;
        } else {
            throw error(
                'No se encuentra composer.json en ' . $deployPath
                . ' ni en ' . $nestedComposerPath
                . '. Comprueba que deploy:upload_code haya copiado el proyecto.'
            );
        }
    }

    run(sprintf(
        'cd %s && COMPOSER_ALLOW_SUPERUSER=1 %s install %s',
        escapeshellarg($composerPath),
        $composer,
        $options
    ));
});

desc('Crea la carpeta var remota con permisos de escritura');
task('deploy:prepare_var', function () {
    $deployPath = parse('{{deploy_path}}');
    $varPath = $deployPath . '/var';

    run('mkdir -p ' . escapeshellarg($varPath));
    run('chmod -R a+rwX ' . escapeshellarg($varPath));
});

desc('Muestra resumen del despliegue');
task('deploy:summary', function () {
    if (has('deploy_version')) {
        $version = get('deploy_version');
    } else {
        $localPath = rtrim(parse('{{local_path}}'), '/\\');
        $versionFile = parse('{{deployment_version_file}}');
        $versionData = json_decode((string) file_get_contents($localPath . '/' . $versionFile), true);
        $version = is_array($versionData) && isset($versionData['version'])
            ? (string) $versionData['version']
            : '00000000';
    }

    $environment = has('stage') ? get('stage') : currentHost()->getAlias();

    writeln($version);
    writeln('deployed_at: ' . date('Y-m-d H:i:s'));
    if (has('rollback_tag')) {
        writeln('tag: ' . get('rollback_tag'));
    } else {
        $branch = has('branch') ? get('branch') : trim(runLocally('git branch --show-current'));
        writeln('branch: ' . $branch);
    }
    writeln('environment: ' . $environment);
});

desc('Registra un despliegue finalizado correctamente');
task('deploy:record_success', function () {
    if (has('rollback_tag')) {
        $detail = 'Rollback completado usando el tag ' . get('rollback_tag') . '.';
    } else {
        $detail = 'Despliegue completado correctamente.';
    }

    if (has('deployment_tag_skipped') && get('deployment_tag_skipped')) {
        $detail .= ' Se omitio la creacion y publicacion del tag de version.';
    }

    writeDeploymentLog(
        DeploymentLogWriter::RESULT_SUCCESS,
        $detail
    );
})->hidden();

desc('Registra un despliegue finalizado con error');
task('deploy:record_failure', function () {
    writeDeploymentLog(
        DeploymentLogWriter::RESULT_FAILURE,
        'El despliegue termino con un error. Consulte la salida de Deployer para obtener el detalle tecnico.'
    );
})->hidden();

// --------------------------------------------
// Confirmar
// --------------------------------------------
desc('Solicita confirmacion antes de desplegar');
task('deploy:confirm', function () {
    $host = currentHost()->getAlias();

    if (!askConfirmation("Continuar con el despliegue en {$host}?")) 
    {
        $message = 'Despliegue no confirmado por el usuario.';
        writeDeploymentLog(DeploymentLogWriter::RESULT_CANCELLED, $message);
        throw new GracefulShutdownException($message);
    }
})->hidden();


desc('Solicita confirmacion antes de rollback');
task('rollback:confirm', function () 
{
    $host = currentHost()->getAlias();

    if (!askConfirmation("Continuar con el rollback en {$host}?")) 
    {
        $message = 'Despliegue no rollback por el usuario.';
        writeDeploymentLog(DeploymentLogWriter::RESULT_CANCELLED, $message);
        throw new GracefulShutdownException($message);
    }
})->hidden();
