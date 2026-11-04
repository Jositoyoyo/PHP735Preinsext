<?php

namespace Tests\Console\Unit\Backoffice;

use Console\Backoffice\UserSendCredentialsCommand;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\Console\Unit\Support\ConsoleCommandUnitTestCase;

class UserSendCredentialsCommandTest extends ConsoleCommandUnitTestCase
{
    /**
     * @dataProvider invalidIds
     */
    public function testRejectsMissingOrInvalidAdministratorId(array $input): void
    {
        $command = new UserSendCredentialsCommand();
        $this->configureCommand($command);
        $tester = new CommandTester($command);

        self::assertSame(2, $tester->execute($input));
        self::assertStringContainsString('entero positivo', $tester->getDisplay());
    }

    public function invalidIds(): array
    {
        return [
            'missing' => [[]],
            'text' => [['--id' => 'abc']],
            'zero' => [['--id' => '0']],
            'negative' => [['--id' => '-2']],
        ];
    }

    public function testAcceptsPositiveNumericAdministratorId(): void
    {
        $command = new UserSendCredentialsCommand();
        $this->configureCommand($command);
        $tester = new CommandTester($command);

        self::assertSame(0, $tester->execute(['--id' => '42']));
        self::assertStringContainsString('Credenciales de acceso enviadas', $tester->getDisplay());
    }
}
