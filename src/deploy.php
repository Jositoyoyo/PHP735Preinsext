<?php

namespace Deployer;

require __DIR__ . '/vendor/autoload.php';
require dirname(__DIR__) . '/.support/deploy/DailyMarkdownLogWriter.php';
require dirname(__DIR__) . '/.support/deploy/DeploymentLogWriter.php';
require dirname(__DIR__) . '/.support/deploy/QualityLogWriter.php';
require dirname(__DIR__) . '/.support/deploy/DeploymentVersionGenerator.php';
require dirname(__DIR__) . '/.support/deploy/DeploymentTagPolicy.php';
require dirname(__DIR__) . '/.support/deploy/disabled_commands.php';
require dirname(__DIR__) . '/.support/deploy/config.php';
require dirname(__DIR__) . '/.support/deploy/utils.php';
require dirname(__DIR__) . '/.support/deploy/quality.php';
require dirname(__DIR__) . '/.support/deploy/git.php';
require dirname(__DIR__) . '/.support/deploy/deploy.php';

// --------------------------------------------
// Flujo de despliegue a desarrollo
// --------------------------------------------
desc('Realizar despliegue simple a desarrollo');
task('deploy:desarrollo', [
    'git:show_current',
    'utils:info',
    'deploy:confirm',
    'deploy:validate',
    'deploy:validate_path',
    'deploy:clean_remote',
    'deploy:update_version',
    'deploy:upload_code',
    'deploy:composer_install',
    'deploy:prepare_var',
    'deploy:summary',
    'git:tag_version_confirmed',
    'deploy:record_success',
])
    ->select('desarrollo');

fail('deploy:desarrollo', 'deploy:record_failure');

// --------------------------------------------
// Flujo de despliegue a produccion
// --------------------------------------------
desc('Realizar despliegue simple a produccion');
task('deploy:produccion', [
    'git:show_current',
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
    'git:tag_version_confirmed',
    'deploy:record_success',
])
    ->select('produccion');

fail('deploy:produccion', 'deploy:record_failure');


// --------------------------------------------
// Flujo de rollback en desarrollo
// --------------------------------------------
desc('Rollback para desarrollo');
task('rollback:desarrollo', [
    'git:show_current',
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

fail('deploy:desarrollo', 'deploy:record_failure');

// --------------------------------------------
// Flujo de rollback en desarrollo
// --------------------------------------------
desc('Rollback para produccion');
task('rollback:produccion', [
    'git:show_current',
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

fail('deploy:produccion', 'deploy:record_failure');


