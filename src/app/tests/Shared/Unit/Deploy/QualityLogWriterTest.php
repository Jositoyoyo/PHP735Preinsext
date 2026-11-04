<?php

namespace Tests\Shared\Unit\Deploy;

use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;
use Preinsext\Support\Deploy\QualityLogWriter;

require_once dirname(__DIR__, 6) . '/.support/deploy/DailyMarkdownLogWriter.php';
require_once dirname(__DIR__, 6) . '/.support/deploy/QualityLogWriter.php';

class QualityLogWriterTest extends TestCase
{
    /** @var string */
    private $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'preinsext-quality-log-' . uniqid('', true);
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

    public function testCreatesDailyLocalFileWithQualityData(): void
    {
        $writer = new QualityLogWriter($this->directory);
        $date = new DateTimeImmutable('2026-08-25 15:42:17', new DateTimeZone('Europe/Madrid'));

        $path = $writer->write(
            QualityLogWriter::ENVIRONMENT_LOCAL,
            $date,
            'quality:lint',
            'LINT PHP',
            QualityLogWriter::RESULT_SUCCESS
        );

        self::assertSame($this->directory . DIRECTORY_SEPARATOR . 'local-2026-08-25.md', $path);
        self::assertFileExists($path);

        $content = file_get_contents($path);
        self::assertStringContainsString('# Historial de quality: local (2026-08-25)', $content);
        self::assertStringContainsString('## 2026-08-25 15:42:17', $content);
        self::assertStringContainsString('- **Entorno:** local', $content);
        self::assertStringContainsString('<code>quality:lint</code>', $content);
        self::assertStringContainsString('<code>LINT PHP</code>', $content);
        self::assertStringContainsString('- **Resultado:** ÉXITO', $content);
    }

    public function testAppendsEveryExecutedQualityTaskWithoutRepeatingHeader(): void
    {
        $writer = new QualityLogWriter($this->directory);
        $date = new DateTimeImmutable('2026-08-25 10:00:00', new DateTimeZone('Europe/Madrid'));
        $tasks = [
            'quality:unit_test' => 'TESTS UNITARIOS',
            'quality:integration_test' => 'TESTS INTEGRACION',
            'quality:functional_test' => 'TESTS FUNCIONALES',
            'quality:test' => 'TESTS BACKOFFICE Y PREINSEXT',
            'quality:lint' => 'LINT PHP',
            'quality:analyse' => 'PHPSTAN',
            'quality:cs' => 'PHP_CODESNIFFER',
        ];

        foreach ($tasks as $task => $title) {
            $path = $writer->write(
                QualityLogWriter::ENVIRONMENT_LOCAL,
                $date,
                $task,
                $title,
                QualityLogWriter::RESULT_SUCCESS
            );
        }

        $content = file_get_contents($path);
        self::assertSame(1, substr_count($content, '# Historial de quality:'));
        self::assertSame(count($tasks), substr_count($content, '## 2026-08-25'));

        foreach ($tasks as $task => $title) {
            self::assertStringContainsString('<code>' . $task . '</code>', $content);
            self::assertStringContainsString('<code>' . $title . '</code>', $content);
        }
    }

    public function testSeparatesFilesByEnvironmentAndDateAndRecordsFailure(): void
    {
        $writer = new QualityLogWriter($this->directory);

        $localPath = $writer->write(
            QualityLogWriter::ENVIRONMENT_LOCAL,
            new DateTimeImmutable('2026-08-25 23:59:59', new DateTimeZone('Europe/Madrid')),
            'quality:lint',
            'LINT PHP',
            QualityLogWriter::RESULT_SUCCESS
        );
        $developmentPath = $writer->write(
            QualityLogWriter::ENVIRONMENT_DEVELOPMENT,
            new DateTimeImmutable('2026-08-26 00:00:01', new DateTimeZone('Europe/Madrid')),
            'quality:analyse',
            'PHPSTAN',
            QualityLogWriter::RESULT_FAILURE
        );

        self::assertNotSame($localPath, $developmentPath);
        self::assertStringContainsString('desarrollo-2026-08-26.md', $developmentPath);
        self::assertStringContainsString('- **Resultado:** FALLO', file_get_contents($developmentPath));
    }

    public function testResolvesEnvironmentAndUsesMadridTimezone(): void
    {
        self::assertSame(
            QualityLogWriter::ENVIRONMENT_DEVELOPMENT,
            QualityLogWriter::environmentForCommand('deploy:promocionar')
        );
        self::assertSame(
            QualityLogWriter::ENVIRONMENT_LOCAL,
            QualityLogWriter::environmentForCommand('quality:check')
        );
        self::assertSame(QualityLogWriter::TIMEZONE, QualityLogWriter::now()->getTimezone()->getName());
    }

    public function testEscapesTaskTitleAsHtmlCode(): void
    {
        $writer = new QualityLogWriter($this->directory);

        $path = $writer->write(
            QualityLogWriter::ENVIRONMENT_LOCAL,
            new DateTimeImmutable('2026-08-25 12:00:00', new DateTimeZone('Europe/Madrid')),
            'quality:test',
            'TEST <script>alert("x")</script>',
            QualityLogWriter::RESULT_FAILURE
        );

        $content = file_get_contents($path);
        self::assertStringNotContainsString('<script>', $content);
        self::assertStringContainsString(
            '<code>TEST &lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;</code>',
            $content
        );
    }
}
