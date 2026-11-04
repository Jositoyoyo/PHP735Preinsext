<?php

namespace Preinsext\Support\Deploy;

use DateTimeInterface;
use InvalidArgumentException;

final class DeploymentLogWriter
{
    public const RESULT_SUCCESS = 'ÉXITO';
    public const RESULT_FAILURE = 'FALLO';
    public const RESULT_CANCELLED = 'CANCELADO';

    /** @var DailyMarkdownLogWriter */
    private $dailyWriter;

    public function __construct(string $directory)
    {
        $this->dailyWriter = new DailyMarkdownLogWriter($directory);
    }

    public function write(string $environment, DateTimeInterface $deployedAt, string $result, string $detail): string
    {
        $this->assertEnvironment($environment);
        $this->assertResult($result);
        $date = $deployedAt->format('Y-m-d');
        $filename = $environment . '-' . $date . '.md';
        $header = "# Historial de despliegues: {$environment} ({$date})\n\n";
        $entry = $this->formatEntry($environment, $deployedAt, $result, $detail);

        return $this->dailyWriter->append($filename, $header, $entry);
    }

    private function assertEnvironment(string $environment): void
    {
        if (!in_array($environment, ['desarrollo', 'produccion'], true)) {
            throw new InvalidArgumentException("Entorno de despliegue no valido: {$environment}");
        }
    }

    private function assertResult(string $result): void
    {
        $validResults = [self::RESULT_SUCCESS, self::RESULT_FAILURE, self::RESULT_CANCELLED];

        if (!in_array($result, $validResults, true)) {
            throw new InvalidArgumentException("Resultado de despliegue no valido: {$result}");
        }
    }

    private function formatEntry(
        string $environment,
        DateTimeInterface $deployedAt,
        string $result,
        string $detail
    ): string {
        $safeDetail = htmlspecialchars($detail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return "## {$deployedAt->format('Y-m-d H:i:s')}\n\n"
            . "- **Entorno:** {$environment}\n"
            . "- **Resultado:** {$result}\n"
            . "- **Detalle:**\n\n"
            . "  <pre>{$safeDetail}</pre>\n\n";
    }
}
