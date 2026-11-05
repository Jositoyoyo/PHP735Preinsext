<?php

namespace Deployer;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/deploy/bootstrap.php';
require __DIR__ . '/deploy/config.php';
require __DIR__ . '/deploy/quality.php';

// --------------------------------------------
// Flujo de despliegue a desarrollo
// --------------------------------------------
desc('Realizar despliegue simple a desarrollo');
task('deploy:desarrollo', [
    'utils:info',
    'deploy:confirm',
    'deploy:validate',
    'deploy:validate_path',
    'deploy:clean_remote',
    'deploy:upload_code',
    'deploy:composer_install',
    'deploy:prepare_var',
    'deploy:summary',
    'deploy:record_success',
])->select('desarrollo');

fail('deploy:desarrollo', 'deploy:record_failure');

// --------------------------------------------
// Flujo de despliegue a produccion
// --------------------------------------------
desc('Realizar despliegue simple a produccion');
task('deploy:produccion', [
    'utils:info',
    'deploy:confirm',
    'quality:unit_test_confirmed',
    'deploy:validate',
    'deploy:validate_path',
    'deploy:clean_remote',
    'deploy:update_version',
    'deploy:upload_code',
    'deploy:composer_install',
    'deploy:prepare_var',
    'deploy:summary',
    'deploy:record_success',
])->select('produccion');

fail('deploy:produccion', 'deploy:record_failure');

// --------------------------------------------
// Flujos de rollback
// --------------------------------------------
desc('Rollback para desarrollo');
task('rollback:desarrollo', [
    'rollback:confirm',
    'deploy:validate',
    'deploy:validate_path',
    'deploy:backup',
    'deploy:clean_remote',
    'deploy:upload_code',
    'deploy:composer_install',
    'deploy:prepare_var',
    'deploy:summary',
    'deploy:record_success',
])->select('desarrollo');

fail('rollback:desarrollo', 'deploy:record_failure');

desc('Rollback para produccion');
task('rollback:produccion', [
    'rollback:confirm',
    'deploy:validate',
    'deploy:validate_path',
    'deploy:backup',
    'deploy:clean_remote',
    'deploy:upload_code',
    'deploy:composer_install',
    'deploy:prepare_var',
    'deploy:summary',
    'deploy:record_success',
])->select('produccion');

fail('rollback:produccion', 'deploy:record_failure');
