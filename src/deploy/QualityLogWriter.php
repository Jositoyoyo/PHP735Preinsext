<?php

namespace Preinsext\Support\Deploy;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;

final class QualityLogWriter
{
    public const RESULT_SUCCESS = 'ÉXITO';
    public const RESULT_FAILURE = 'FALLO';
    public const ENVIRONMENT_LOCAL = 'local';
    public const ENVIRONMENT_DEVELOPMENT = 'desarrollo';
    public const TIMEZONE = 'Europe/Madrid';

    /** @var DailyMarkdownLogWriter */
    private $dailyWriter;

    public function __construct(string $directory)
    {
        $this->dailyWriter = new DailyMarkdownLogWriter($directory);
    }

    public static function environmentForCommand(string $command): string
    {
        return $command === 'deploy:promocionar'
            ? self::ENVIRONMENT_DEVELOPMENT
            : self::ENVIRONMENT_LOCAL;
    }

    public static function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone(self::TIMEZONE));
    }

    public function write(
        string $environment,
        DateTimeInterface $executedAt,
        string $task,
        string $title,
        string $result
    ): string {
        $this->assertEnvironment($environment);
        $this->assertTask($task);
        $this->assertResult($result);

        $date = $executedAt->format('Y-m-d');
        $filename = $environment . '-' . $date . '.md';
        $header = "# Historial de quality: {$environment} ({$date})\n\n";
        $entry = $this->formatEntry($environment, $executedAt, $task, $title, $result);

        return $this->dailyWriter->append($filename, $header, $entry);
    }

    private function assertEnvironment(string $environment): void
    {
        $validEnvironments = [self::ENVIRONMENT_LOCAL, self::ENVIRONMENT_DEVELOPMENT];

        if (!in_array($environment, $validEnvironments, true)) {
            throw new InvalidArgumentException("Entorno de quality no valido: {$environment}");
        }
    }

    private function assertTask(string $task): void
    {
        if (preg_match('/^quality:[a-z_]+$/', $task) !== 1) {
            throw new InvalidArgumentException("Tarea de quality no valida: {$task}");
        }
    }

    private function assertResult(string $result): void
    {
        if (!in_array($result, [self::RESULT_SUCCESS, self::RESULT_FAILURE], true)) {
            throw new InvalidArgumentException("Resultado de quality no valido: {$result}");
        }
    }

    private function formatEntry(
        string $environment,
        DateTimeInterface $executedAt,
        string $task,
        string $title,
        string $result
    ): string {
        $safeTask = htmlspecialchars($task, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return "## {$executedAt->format('Y-m-d H:i:s')}\n\n"
            . "- **Entorno:** {$environment}\n"
            . "- **Tarea:** <code>{$safeTask}</code>\n"
            . "- **Tipo:** <code>{$safeTitle}</code>\n"
            . "- **Resultado:** {$result}\n\n";
    }
}
