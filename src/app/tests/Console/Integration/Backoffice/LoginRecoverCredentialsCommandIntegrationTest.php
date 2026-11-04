<?php

namespace Tests\Console\Integration\Backoffice;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Console\Backoffice\LoginRecoverCredentialsCommand;
use Tests\Console\Integration\Support\ConsoleCommandIntegrationTestCase;

class LoginRecoverCredentialsCommandIntegrationTest extends ConsoleCommandIntegrationTestCase
{
    public function testConsoleRunUpdatesTemporaryPasswordAndCapturesRenderedEmail(): void
    {
        $admin = new Administrador('42', 'Ana', 'ana@uimp.es', 'old-hash', new \DateTime());
        $repository = $this->administradorRepository($admin, '42');
        $mailer = $this->recordingMailer();
        $generator = new class implements PasswordGeneratorInterface {
            public function generate(int $length): string
            {
                if ($length !== 16) {
                    throw new \RuntimeException('Unexpected password length.');
                }
                return 'integrationPass1';
            }
        };
        $hasher = new class implements PasswordHasherInterface {
            public function hash(string $plainPassword): string { return 'hash:' . $plainPassword; }
            public function verify(string $plainPassword, string $storedPasswordHash): bool { return false; }
        };
        $command = new LoginRecoverCredentialsCommand($repository, $mailer, $generator, $hasher);

        $tester = $this->runConsoleCommand($command, ['--codnum' => '42']);

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString('Correo enviado', $tester->getDisplay());
        self::assertSame('hash:integrationPass1', $admin->getTemporaryPasswordHash());
        self::assertTrue($admin->mustChangePassword());
        self::assertCount(1, $repository->updated);
        self::assertCount(1, $mailer->messages);
        self::assertSame('ana@uimp.es', $mailer->messages[0]['to']);
        self::assertSame('Credenciales de acceso al Backoffice', $mailer->messages[0]['subject']);
        self::assertStringContainsString('Ana', $mailer->messages[0]['html']);
        self::assertStringContainsString('integrationPass1', $mailer->messages[0]['html']);
    }
}
