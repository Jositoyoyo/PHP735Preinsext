<?php

namespace Tests\Shared\Unit\Deploy;

use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;
use Preinsext\Support\Deploy\DeploymentLogWriter;

require_once dirname(__DIR__, 6) . '/.support/deploy/DailyMarkdownLogWriter.php';
require_once dirname(__DIR__, 6) . '/.support/deploy/DeploymentLogWriter.php';

class DeploymentLogWriterTest extends TestCase
{
    /** @var string */
    private $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'preinsext-deploy-log-' . uniqid('', true);
    }

    protected function tearDown(): void
    {
        if (!is_dir($this->directory)) {
            return;
        }

        foreach (glob($this->directory . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            unlink($file);
        }

        rmdir($this->directory);
    }

    public function testCreatesDailyFileWithDeploymentData(): void
    {
        $writer = new DeploymentLogWriter($this->directory);
        $date = new DateTimeImmutable('2026-08-25 14:35:17', new DateTimeZone('Europe/Madrid'));

        $path = $writer->write('desarrollo', $date, DeploymentLogWriter::RESULT_SUCCESS, 'Correcto');

        self::assertSame($this->directory . DIRECTORY_SEPARATOR . 'desarrollo-2026-08-25.md', $path);
        self::assertFileExists($path);

        $content = file_get_contents($path);
        self::assertStringContainsString('# Historial de despliegues: desarrollo (2026-08-25)', $content);
        self::assertStringContainsString('## 2026-08-25 14:35:17', $content);
        self::assertStringContainsString('- **Entorno:** desarrollo', $content);
        self::assertStringContainsString('- **Resultado:** ÉXITO', $content);
        self::assertStringContainsString('<pre>Correcto</pre>', $content);
    }

    public function testAppendsSeveralDeploymentsToTheSameDailyFile(): void
    {
        $writer = new DeploymentLogWriter($this->directory);

        $path = $writer->write(
            'produccion',
            new DateTimeImmutable('2026-08-25 09:00:00'),
            DeploymentLogWriter::RESULT_FAILURE,
            'Primer intento'
        );
        $writer->write(
            'produccion',
            new DateTimeImmutable('2026-08-25 10:00:00'),
            DeploymentLogWriter::RESULT_SUCCESS,
            'Segundo intento'
        );

        $content = file_get_contents($path);
        self::assertSame(1, substr_count($content, '# Historial de despliegues:'));
        self::assertSame(2, substr_count($content, '## 2026-08-25'));
        self::assertStringContainsString('- **Resultado:** FALLO', $content);
        self::assertStringContainsString('- **Resultado:** ÉXITO', $content);
    }

    public function testSeparatesFilesByEnvironmentAndDate(): void
    {
        $writer = new DeploymentLogWriter($this->directory);

        $developmentPath = $writer->write(
            'desarrollo',
            new DateTimeImmutable('2026-08-25 23:59:59'),
            DeploymentLogWriter::RESULT_SUCCESS,
            'Desarrollo'
        );
        $productionPath = $writer->write(
            'produccion',
            new DateTimeImmutable('2026-08-26 00:00:01'),
            DeploymentLogWriter::RESULT_CANCELLED,
            'Produccion'
        );

        self::assertNotSame($developmentPath, $productionPath);
        self::assertFileExists($developmentPath);
        self::assertFileExists($productionPath);
        self::assertStringContainsString('- **Resultado:** CANCELADO', file_get_contents($productionPath));
    }

    public function testEscapesHtmlAndPreservesMultilineDetail(): void
    {
        $writer = new DeploymentLogWriter($this->directory);

        $path = $writer->write(
            'desarrollo',
            new DateTimeImmutable('2026-08-25 12:00:00'),
            DeploymentLogWriter::RESULT_FAILURE,
            "Error <script>alert('x')</script>\n**detalle**"
        );

        $content = file_get_contents($path);
        self::assertStringNotContainsString('<script>', $content);
        self::assertStringContainsString('&lt;script&gt;alert(&#039;x&#039;)&lt;/script&gt;', $content);
        self::assertStringContainsString("\n**detalle**", $content);
    }
}
