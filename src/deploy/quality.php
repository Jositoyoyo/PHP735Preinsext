<?php

namespace Deployer;

use Preinsext\Support\Deploy\QualityLogWriter;
use Throwable;

// ----------------------------------------
// Calidad y tests
// ----------------------------------------
const QUALITY_SOURCE_PATHS = 'app/backoffice app/preinsext';
const QUALITY_TEST_SUITES = 'Backoffice Unit,Backoffice Integration,Backoffice Functional,'
    . 'Preinsext Unit,Preinsext Integration,Preinsext Functional';
const QUALITY_UNIT_TEST_SUITES = 'Backoffice Unit,Preinsext Unit';
const QUALITY_INTEGRATION_TEST_SUITES = 'Backoffice Integration,Preinsext Integration';
const QUALITY_FUNCTIONAL_TEST_SUITES = 'Backoffice Functional,Preinsext Functional';

desc('Ejecuta los tests unitarios');
task('quality:unit_test', function () {
    runQualityCommand(
        'quality:unit_test',
        'TESTS UNITARIOS',
        phpunitCommand(QUALITY_UNIT_TEST_SUITES)
    );
});

desc('Ejecuta los tests unitarios y permite continuar tras confirmacion si fallan');
task('quality:unit_test_confirmed', function () {
    runQualityCommand(
        'quality:unit_test',
        'TESTS UNITARIOS',
        phpunitCommand(QUALITY_UNIT_TEST_SUITES),
        true
    );
})->hidden();

desc('Ejecuta los tests de integracion');
task('quality:integration_test', function () {
    runQualityCommand(
        'quality:integration_test',
        'TESTS INTEGRACION',
        phpunitCommand(QUALITY_INTEGRATION_TEST_SUITES)
    );
});

desc('Ejecuta los tests funcionales');
task('quality:functional_test', function () {
    runQualityCommand(
        'quality:functional_test',
        'TESTS FUNCIONALES',
        phpunitCommand(QUALITY_FUNCTIONAL_TEST_SUITES)
    );
});

desc('Ejecuta todos los tests de Backoffice y Preinsext');
task('quality:test', function () {
    runQualityCommand(
        'quality:test',
        'TESTS BACKOFFICE Y PREINSEXT',
        phpunitCommand(QUALITY_TEST_SUITES)
    );
});


desc('Ejecuta parallel-lint sobre el codigo PHP');
task('quality:lint', function () {
    runQualityCommand(
        'quality:lint',
        'LINT PHP',
        qualityComposerExec('parallel-lint ' . QUALITY_SOURCE_PATHS)
    );
});

desc('Ejecuta PHPStan');
task('quality:analyse', function () {
    runQualityCommand(
        'quality:analyse',
        'PHPSTAN',
        qualityComposerExec('phpstan analyse ' . QUALITY_SOURCE_PATHS . ' --level=4 --memory-limit=512M')
    );
});

desc('Ejecuta PHP_CodeSniffer');
task('quality:cs', function () {
    runQualityCommand(
        'quality:cs',
        'PHP_CODESNIFFER',
        qualityComposerExec('phpcs --standard=phpcs.xml ' . QUALITY_SOURCE_PATHS)
    );
});

desc('Ejecuta validaciones de calidad');
task('quality:all',
[
    'quality:lint',
    'quality:analyse',
    'quality:cs',
]);

desc('Ejecuta calidad y tests');
task('quality:check',
[
    'quality:lint',
    'quality:analyse',
    'quality:cs',
    'quality:test',
    'quality:functional_test',
]);

function runQualityCommand(
    string $taskName,
    string $title,
    string $command,
    bool $confirmAfterFailure = false
): void
{
    writeln('---------------------------------------');
    writeln($title);
    writeln('---------------------------------------');

    try {
        $output = runLocally($command);
    } catch (Throwable $exception) {
        try {
            writeQualityLog($taskName, $title, QualityLogWriter::RESULT_FAILURE);
        } catch (Throwable $logException) {
            writeln('<error>No se pudo registrar el resultado de quality: '
                . $logException->getMessage() . '</error>');
        }

        if ($confirmAfterFailure && askConfirmation(
            'Los tests unitarios han fallado. Continuar bajo su propia responsabilidad?',
            false
        )) {
            writeln('<comment>Se continua con el despliegue bajo confirmacion expresa.</comment>');
            return;
        }

        throw $exception;
    }

    writeln($output);
    writeQualityLog($taskName, $title, QualityLogWriter::RESULT_SUCCESS);
}

function writeQualityLog(string $taskName, string $title, string $result): void
{
    $environment = get('quality_log_environment', QualityLogWriter::ENVIRONMENT_LOCAL);
    $writer = new QualityLogWriter(parse('{{quality_log_path}}'));
    $path = $writer->write($environment, QualityLogWriter::now(), $taskName, $title, $result);

    writeln("Historial de quality actualizado: {$path}");
}

function phpunitCommand(string $suites): string
{
    return qualityComposerExec('phpunit --configuration=phpunit.xml.dist --testsuite ')
        . escapeshellarg($suites);
}

function qualityComposerExec(string $command): string
{
    $projectPath = rtrim(parse('{{local_path}}'), '/\\');

    return 'composer --working-dir=' . escapeshellarg($projectPath) . ' exec -- ' . $command;
}
