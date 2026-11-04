<?php

namespace Tests\Shared\Unit\Deploy;

use PHPUnit\Framework\TestCase;

class DeploymentWorkflowTaggingTest extends TestCase
{
    public function testEachDeploymentGeneratesVersionOnceBeforeUploadAndTagsAfterDeployment(): void
    {
        $root = dirname(__DIR__, 6);
        $script = (string) file_get_contents($root . '/src/deploy.php');

        foreach (['desarrollo', 'produccion'] as $environment) {
            $start = strpos($script, "task('deploy:{$environment}', [");
            self::assertNotFalse($start);
            $end = strpos($script, "fail('deploy:{$environment}',", $start);
            self::assertNotFalse($end);
            $workflow = substr($script, $start, $end - $start);

            self::assertSame(1, substr_count($workflow, "'deploy:update_version'"));
            $tagTask = $environment === 'desarrollo'
                ? "'git:tag_version_confirmed'"
                : "'git:tag_version'";
            self::assertSame(1, substr_count($workflow, $tagTask));
            self::assertLessThan(
                strpos($workflow, "'deploy:upload_code'"),
                strpos($workflow, "'deploy:update_version'")
            );
            self::assertGreaterThan(
                strpos($workflow, "'deploy:summary'"),
                strpos($workflow, $tagTask)
            );
            self::assertLessThan(
                strpos($workflow, "'deploy:record_success'"),
                strpos($workflow, $tagTask)
            );
        }
    }

    public function testOnlyDevelopmentUsesTheConfirmingUnitTestGate(): void
    {
        $root = dirname(__DIR__, 6);
        $script = (string) file_get_contents($root . '/src/deploy.php');
        $quality = (string) file_get_contents($root . '/.support/deploy/quality.php');
        $developmentStart = strpos($script, "task('deploy:desarrollo', [");
        $productionStart = strpos($script, "task('deploy:produccion', [");
        $developmentWorkflow = substr($script, $developmentStart, $productionStart - $developmentStart);
        $productionWorkflow = substr($script, $productionStart);

        self::assertSame(1, substr_count($developmentWorkflow, "'quality:unit_test_confirmed'"));
        self::assertSame(0, substr_count($productionWorkflow, "'quality:unit_test_confirmed'"));
        self::assertStringContainsString('askConfirmation(', $quality);
        self::assertStringContainsString(
            'writeQualityLog($taskName, $title, QualityLogWriter::RESULT_FAILURE)',
            $quality
        );
    }

    public function testFailedDeploymentHookDoesNotCreateOrPushTags(): void
    {
        $root = dirname(__DIR__, 6);
        $script = (string) file_get_contents($root . '/.support/deploy/deploy.php');

        $deployScript = (string) file_get_contents($root . '/src/deploy.php');
        self::assertStringContainsString("fail('deploy:desarrollo', 'deploy:record_failure');", $deployScript);
        self::assertStringContainsString("fail('deploy:produccion', 'deploy:record_failure');", $deployScript);

        $failureTaskStart = strpos($script, "task('deploy:record_failure'");
        self::assertNotFalse($failureTaskStart);
        $failureTask = substr($script, $failureTaskStart);
        self::assertStringNotContainsString('git:tag_version', $failureTask);
    }
}
