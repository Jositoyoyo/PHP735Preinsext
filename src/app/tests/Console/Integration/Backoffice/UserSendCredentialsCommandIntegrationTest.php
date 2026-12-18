<?php

namespace Tests\Console\Integration\Backoffice;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Console\Backoffice\UserSendCredentialsCommand;
use Tests\Console\Integration\Support\ConsoleCommandIntegrationTestCase;

class UserSendCredentialsCommandIntegrationTest extends ConsoleCommandIntegrationTestCase
{
    public function testConsoleRunUpdatesTemporaryPasswordAndRendersEmail(): void
    {
        $admin = new Administrador('42', 'Ana', 'ana@example.test', 'old-hash', new \DateTime());
        $repository = $this->administradorRepository($admin, '42');
        $mailer = $this->recordingMailer();
        $generator = new class implements PasswordGeneratorInterface {
            public function generate(int $length): string { return 'integrationPass1'; }
        };
        $hasher = new class implements PasswordHasherInterface {
            public function hash(string $plainPassword): string { return 'hash:' . $plainPassword; }
            public function verify(string $plainPassword, string $storedPasswordHash): bool { return false; }
        };
        $command = new UserSendCredentialsCommand($repository, $mailer, $generator, $hasher);
        $tester = $this->runConsoleCommand($command, ['--id' => '42']);

        self::assertSame(0, $tester->getStatusCode());
        self::assertSame('hash:integrationPass1', $admin->getTemporaryPasswordHash());
        self::assertCount(1, $repository->updated);
        self::assertCount(1, $mailer->messages);
        self::assertSame('ana@example.test', $mailer->messages[0]['to']);
        self::assertStringContainsString('Ana', $mailer->messages[0]['html']);
        self::assertStringContainsString('integrationPass1', $mailer->messages[0]['html']);
    }
}
