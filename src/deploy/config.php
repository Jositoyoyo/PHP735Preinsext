<?php

namespace Deployer;

// ----------------------------------------
// Configuracion global
// ----------------------------------------
set('application', 'preinsext');
set('repository', 'https://github.com/Jositoyoyo/preinsext.git');
set('git_clean_ignore_paths', [
    '.deploy/*_cop.php',
]);
set('default_timeout', 600);
set('bin/php', 'php');
set('bin/composer', 'composer');
set('local_path', dirname(__DIR__, 2));
set('deploy_source_path', dirname(__DIR__, 2) . '/src');
set('deployment_log_path', dirname(__DIR__, 2) . '/.support/deployments');
set('quality_log_path', dirname(__DIR__, 2) . '/.support/quality');
set('deployment_version_file', 'src/VERSION.json');
set('deployment_version_timezone', 'Europe/Madrid');
set('backup_path', '/datos/apps/html/backups');
set('composer_install_options', '--no-dev --prefer-dist --no-interaction --optimize-autoloader');
set('deploy_upload_excludes', [
    '.env',
    '.env.*',
    'app/*/.env',
    'app/*/.env.*',
    'deploy.php',
    'vendor',
    'var/cache',
    'var/log',
]);
set('deploy_upload_excludes_produccion', [
    'phpunit.xml.dist',
]);
set('ssh_type', 'native');
set('ssh_multiplexing', true);      // Multiplexing para conexiones más rápidas
set('default_selector', function ()
{
    $command = input()->getFirstArgument();

    if ($command === 'deploy:desarrollo' || $command === 'rollback:desarrollo') 
    {
        return 'desarrollo';
    }

    if ($command === 'deploy:produccion' || $command === 'rollback:produccion') 
    {
        return 'produccion';
    }

    if ($command === 'deploy') 
    {
        return 'all';
    }

    if (strpos((string) $command, 'git:') === 0) 
    {
        return 'localhost';
    }

    if (strpos((string) $command, 'quality:') === 0) 
    {
        return 'localhost';
    }

    return '';
});

localhost()->set(
    'quality_log_environment',
    \Preinsext\Support\Deploy\QualityLogWriter::environmentForCommand(
        (string) getRequestedCliCommand($_SERVER['argv'] ?? [])
    )
);

host('desarrollo')
    ->setHostname('192.168.1.12')
    ->set('remote_user', 'root')
    ->set('port', 22)
    ->setIdentityFile('/root/.ssh/id_rsa')
    ->set('deploy_path', '/datos/apps/html/preinsext')
    ->set('clean_remote_src_before_upload', true)
    ->set('branch', 'desarrollo')
    ->set('stage', 'desarrollo');

host('produccion')
    ->setHostname('172.16.11.79')
    ->set('remote_user', 'root')
    ->set('port', 22)
    ->set('deploy_path', '/datos/apps/html/preinsext')
    ->set('clean_remote_src_before_upload', true)
    ->set('branch', 'master')
    ->set('stage', 'produccion');
