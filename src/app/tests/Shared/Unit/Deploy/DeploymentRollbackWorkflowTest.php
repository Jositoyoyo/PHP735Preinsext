<?php

namespace Tests\Shared\Unit\Deploy;

use PHPUnit\Framework\TestCase;

class DeploymentRollbackWorkflowTest extends TestCase
{
    public function testProductionRollbackSelectsAndConfirmsTagBeforeBackupAndReplacement(): void
    {
        $root = dirname(__DIR__, 6);
        $script = (string) file_get_contents($root . '/.support/deploy/deploy.php');
        $start = strpos($script, "task('rollback:produccion', [");
        self::assertNotFalse($start);
        $end = strpos($script, "fail('rollback:produccion'", $start);
        self::assertNotFalse($end);
        $workflow = substr($script, $start, $end - $start);

        $orderedTasks = [
            "'git:assert_master'",
            "'git:assert_clean'",
            "'rollback:select_tag'",
            "'deploy:validate'",
            "'deploy:validate_path'",
            "'rollback:confirm'",
            "'rollback:prepare_source'",
            "'rollback:create_backup'",
            "'deploy:clean_remote'",
            "'deploy:upload_code'",
            "'deploy:composer_install'",
            "'deploy:prepare_var'",
            "'deploy:summary'",
            "'rollback:cleanup_source'",
            "'deploy:record_success'",
        ];

        $previousPosition = -1;
        foreach ($orderedTasks as $task) {
            $position = strpos($workflow, $task);
            self::assertNotFalse($position, "No se encontro {$task} en el flujo de rollback.");
            self::assertGreaterThan($previousPosition, $position);
            $previousPosition = $position;
        }

        self::assertStringContainsString("->select('produccion')", $workflow);
        self::assertStringNotContainsString('git:tag_version', $workflow);
    }

    public function testRollbackFailureRestoresTheSpecificBackupAndRecordsFailure(): void
    {
        $root = dirname(__DIR__, 6);
        $script = (string) file_get_contents($root . '/.support/deploy/deploy.php');
        $failureStart = strpos($script, "task('rollback:handle_failure'");
        self::assertNotFalse($failureStart);
        $failureTask = substr($script, $failureStart);

        self::assertStringContainsString("get('rollback_backup_file')", $failureTask);
        self::assertStringContainsString('restoreRemoteDeploymentBackup($backupFile)', $failureTask);
        self::assertStringContainsString('DeploymentLogWriter::RESULT_FAILURE', $failureTask);
        self::assertStringContainsString(
            "fail('rollback:produccion', 'rollback:handle_failure');",
            $script
        );
    }

    public function testRollbackStagingSetsTheApplicationVersionToTheSelectedTag(): void
    {
        $root = dirname(__DIR__, 6);
        $script = (string) file_get_contents($root . '/.support/deploy/deploy.php');
        $prepareStart = strpos($script, "task('rollback:prepare_source'");
        self::assertNotFalse($prepareStart);
        $backupStart = strpos($script, "task('rollback:create_backup'", $prepareStart);
        self::assertNotFalse($backupStart);
        $prepareTask = substr($script, $prepareStart, $backupStart - $prepareStart);

        self::assertStringContainsString('DeploymentVersionGenerator::fromDateTime(', $prepareTask);
        self::assertStringContainsString("set('deploy_source_path', \$temporaryPath)", $prepareTask);
        self::assertStringContainsString("set('deploy_version', \$tag)", $prepareTask);
    }
}
