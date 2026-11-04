<?php

namespace Deployer;

// ----------------------------------------
// Utilidades
// ----------------------------------------
desc('Muestra el estado de almacenamiento remoto');
task('utils:disk-free', function() {
    writeln("---------------------------------------");
    writeln("ESTADO ALMACENAMIENTO");
    writeln("---------------------------------------");
    writeln(run('df -h /'));
});

desc('Muestra la version PHP remota');
task('utils:php-version', function() {
    writeln("---------------------------------------");
    writeln("VERSION PHP");
    writeln("---------------------------------------");
    writeln(run('php -v'));
});

desc('Muestra la configuracion IP remota');
task('utils:ip-config', function() {
    writeln("---------------------------------------");
    writeln("IP DEL SERVIDOR");
    writeln("---------------------------------------");
    writeln(run('if command -v hostname >/dev/null 2>&1; then hostname -I; elif command -v ip >/dev/null 2>&1; then ip addr; elif command -v ifconfig >/dev/null 2>&1; then ifconfig; else echo "No hay herramienta de red disponible"; fi'));
});

desc('Muestra el directorio de despliegue remoto');
task('utils:deploy-path', function() {
    writeln("---------------------------------------");
    writeln("DIRECTORIO DE DESPLIEGUE");
    writeln("---------------------------------------");
    writeln('{{deploy_path}}');
});

desc('Muestra la configuracion SSH efectiva');
task('utils:ssh-info', function() {
    $host = currentHost();
    $identityFile = $host->getIdentityFile();

    writeln("---------------------------------------");
    writeln("CONFIGURACION SSH");
    writeln("---------------------------------------");
    writeln('alias: ' . $host->getAlias());
    writeln('hostname: ' . $host->getHostname());
    writeln('remote_user: ' . $host->getRemoteUser());
    writeln('port: ' . $host->getPort());
    writeln('ssh_type: ' . get('ssh_type', ''));
    writeln('ssh_multiplexing: ' . (get('ssh_multiplexing') ? 'true' : 'false'));
    writeln('identity_file: ' . ($identityFile !== null ? $identityFile : ''));
    writeln('connection: ' . $host->connectionString());
    writeln('connection_options: ' . $host->connectionOptionsString());
});

desc('Muestra el directorio local del proyecto');
task('utils:local-path', function () {
    
    $localPath = rtrim(parse('{{local_path}}'), '/');

    writeln("---------------------------------------");
    writeln("Directorio local");
    writeln("---------------------------------------");
    writeln("directory : $localPath");


});

desc('Muestra informacion basica del servidor remoto');
task('utils:info', [
    'utils:disk-free',
    'utils:php-version',
    'utils:ip-config',
    'utils:deploy-path',
    'utils:local-path'
]);
