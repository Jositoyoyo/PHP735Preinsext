<?php

namespace Deployer;

desc('Comprueba que el checkout local no tenga cambios ajenos al fichero de version');
task('git:assert_clean', function () {
    $localPath = rtrim(parse('{{local_path}}'), '/\\');
    $versionFile = parse('{{deployment_version_file}}');
    $status = runLocally(
        'git -C ' . escapeshellarg($localPath) . ' status --porcelain --untracked-files=normal'
    );
    $dirtyFiles = [];

    foreach (preg_split('/\r\n|\r|\n/', rtrim($status, "\r\n")) as $line) {
        if ($line === '') {
            continue;
        }

        if (substr($line, 3) !== $versionFile) {
            $dirtyFiles[] = $line;
        }
    }

    if ($dirtyFiles !== []) {
        throw error("El checkout local tiene cambios sin confirmar:\n" . implode("\n", $dirtyFiles));
    }
})->hidden();

desc('Ver la rama activa');
task('git:show_current', function () {
    $localPath = rtrim(parse('{{local_path}}'), '/\\');
    $gitRoot = trim(runLocally(
        'git -C ' . escapeshellarg($localPath) . ' rev-parse --show-toplevel 2>/dev/null || true'
    ));

    if ($gitRoot === '') {
        writeln("No hay un checkout Git en {$localPath}; se continua con el trabajo manual.");
        return;
    }

    $currentBranch = trim(runLocally(
        'git -C ' . escapeshellarg($gitRoot) . ' branch --show-current'
    ));
    writeln("La rama actual de Git es: {$currentBranch}.");
});

desc('Confirmar que la rama actual es master');
task('git:assert_master', function () 
{
    $currentBranch = trim(runLocally('git branch --show-current'));
    $expectedBranch = 'master';

    writeln("Current branch : {$currentBranch}");
    writeln("Expected branch : {$expectedBranch}");

    if ($currentBranch !== $expectedBranch) {
        throw error("La rama actual es '{$currentBranch}'. Se esperaba la rama '{$expectedBranch}'.");
    }
})->hidden();

desc('Crea y envia a origin el tag de la version desplegada');
task('git:tag_version', function () {
    publishDeploymentVersionTag(deploymentVersionForTag());
})->hidden();

desc('Pide confirmacion para crear y publicar el tag de la version desplegada');
task('git:tag_version_confirmed', function () {
    $version = deploymentVersionForTag();

    if (!askConfirmation("Crear y enviar a origin el tag {$version}?", false)) {
        set('deployment_tag_skipped', true);
        writeln("Se omitio la publicacion del tag {$version}.");
        return;
    }

    publishDeploymentVersionTag($version);
})->hidden();

function deploymentVersionForTag(): string
{
    $localPath = rtrim(parse('{{local_path}}'), '/\\');
    $versionFile = parse('{{deployment_version_file}}');
    $versionPath = $localPath . DIRECTORY_SEPARATOR . $versionFile;
    $metadata = json_decode((string) file_get_contents($versionPath), true);
    $version = is_array($metadata) && isset($metadata['version'])
        ? (string) $metadata['version']
        : '';

    if (preg_match('/^\d{8}$/D', $version) !== 1) {
        throw error('VERSION.json no contiene una version diaria valida para crear el tag.');
    }

    return $version;
}

function publishDeploymentVersionTag(string $version): void
{
    $headHash = trim(runLocally('git rev-parse HEAD'));
    $existingTag = trim(runLocally('git tag --list -- ' . escapeshellarg($version)));
    $existingTagHash = $existingTag !== ''
        ? trim(runLocally('git rev-parse ' . escapeshellarg('refs/tags/' . $version . '^{}')))
        : null;
    $localAction = \Preinsext\Support\Deploy\DeploymentTagPolicy::action(
        $version,
        $headHash,
        $existingTagHash
    );

    $remoteRef = 'refs/tags/' . $version;
    $remoteTags = trim(runLocally(
        'git ls-remote --tags origin ' . escapeshellarg($remoteRef) . ' ' . escapeshellarg($remoteRef . '^{}')
    ));
    $remoteTagHash = null;
    foreach (preg_split('/\\r\\n|\\r|\\n/', $remoteTags) as $remoteTagLine) {
        $parts = preg_split('/\\s+/', trim($remoteTagLine));
        if (is_array($parts) && count($parts) >= 2) {
            if ($parts[1] === $remoteRef . '^{}') {
                $remoteTagHash = $parts[0];
                break;
            }
            if ($parts[1] === $remoteRef) {
                $remoteTagHash = $parts[0];
            }
        }
    }
    $remoteAction = \Preinsext\Support\Deploy\DeploymentTagPolicy::action(
        $version,
        $headHash,
        $remoteTagHash
    );

    if ($localAction === \Preinsext\Support\Deploy\DeploymentTagPolicy::ACTION_CREATE) {
        runLocally('git tag ' . escapeshellarg($version) . ' ' . escapeshellarg($headHash));
        writeln("Tag {$version} creado localmente.");
    } else {
        writeln("El tag local {$version} ya apunta a HEAD; se reutiliza.");
    }

    if ($remoteAction === \Preinsext\Support\Deploy\DeploymentTagPolicy::ACTION_CREATE) {
        runLocally('git push origin ' . escapeshellarg($remoteRef));
        writeln("Tag {$version} enviado a origin.");
    } else {
        writeln("El tag remoto {$version} ya apunta a HEAD; no se reescribe.");
    }
}
