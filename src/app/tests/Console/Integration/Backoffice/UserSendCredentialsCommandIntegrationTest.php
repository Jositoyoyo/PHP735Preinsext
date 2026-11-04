<?php

namespace Tests\Console\Integration\Backoffice;

use Console\Backoffice\UserSendCredentialsCommand;
use Tests\Console\Integration\Support\ConsoleCommandIntegrationTestCase;

class UserSendCredentialsCommandIntegrationTest extends ConsoleCommandIntegrationTestCase
{
    public function testConsoleRunRejectsMissingAndInvalidIds(): void
    {
        foreach ([[], ['--id' => 'abc'], ['--id' => '0']] as $arguments) {
            $tester = $this->runConsoleCommand(new UserSendCredentialsCommand(), $arguments);

            self::assertSame(2, $tester->getStatusCode());
            self::assertStringContainsString('entero positivo', $tester->getDisplay());
        }
    }

    public function testConsoleRunAcceptsPositiveIdAndPrintsCurrentCommandResult(): void
    {
        $tester = $this->runConsoleCommand(new UserSendCredentialsCommand(), ['--id' => '42']);

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString('Credenciales de acceso enviadas', $tester->getDisplay());
    }
}
