<?php

namespace Tests\Console\Integration\Command;

use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Infrastructure\CommandRunner\SymfonyCommandRunner;
use PHPUnit\Framework\TestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Console/Integration/Command/CommandRunnerConsoleCommandTest.php --do-not-cache-result
class CommandRunnerConsoleCommandTest extends TestCase
{
    public function testRunsPruebaSumaCommandThroughSymfonyCommandRunner(): void
    {
        $runner = new SymfonyCommandRunner(30.0, $this->projectRoot());

        $output = $runner->runSync(CommandRequest::fromParts([
            PHP_BINARY,
            'console-app.php',
            'common:prueba-suma',
            '4',
            '5.5',
            '--no-ansi',
        ]));

        self::assertStringContainsString('Resultado: 9.5', $output);
    }

    public function testListsConsoleCommandsWithoutExecutingTheirHandlers(): void
    {
        $runner = new SymfonyCommandRunner(30.0, $this->projectRoot());

        $output = $runner->runSync(CommandRequest::fromParts([
            PHP_BINARY,
            'console-app.php',
            'list',
            '--no-ansi',
        ]));

        self::assertStringContainsString('preinsext:solicitud-registro-email', $output);
        self::assertStringContainsString('preinsext:referencia-enviar-email', $output);
        self::assertStringContainsString('backoffice:security-recover-credentials', $output);
        self::assertStringContainsString('backoffice:user-send-credentials', $output);
    }

    public function testRunAsyncStartsProcessWithoutWaitingForCompletion(): void
    {
        $runner = new SymfonyCommandRunner(30.0, $this->projectRoot());

        $runner->runAsync(CommandRequest::fromParts([
            PHP_BINARY,
            'console-app.php',
            'common:prueba-suma',
            '1',
            '2',
            '--no-ansi',
        ]));

        self::assertNotNull($runner->getPid());
    }

    private function projectRoot(): string
    {
        return dirname(__DIR__, 5);
    }
}
