<?php

namespace Tests\Console\Unit\Backoffice;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Contract\Email\MailerInterface;
use Console\Backoffice\LoginRecoverCredentialsCommand;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\Console\Unit\Support\ConsoleCommandUnitTestCase;

class LoginRecoverCredentialsCommandTest extends ConsoleCommandUnitTestCase
{
    public function testReturnsInvalidWhenAdministratorDoesNotExist(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with('404')->willReturn(null);
        $generator = $this->createMock(PasswordGeneratorInterface::class);
        $generator->expects(self::never())->method('generate');
        $hasher = $this->createMock(PasswordHasherInterface::class);
        $hasher->expects(self::never())->method('hash');
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::never())->method('sendHtml');

        $command = new LoginRecoverCredentialsCommand($repository, $mailer, $generator, $hasher);
        $this->configureCommand($command);
        $tester = new CommandTester($command);

        self::assertSame(2, $tester->execute(['--codnum' => '404']));
        self::assertStringContainsString('Usuario no encontrado', $tester->getDisplay());
    }

    public function testTreatsNonNumericAdministratorIdAsNotFound(): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with('invalid')->willReturn(null);
        $generator = $this->createMock(PasswordGeneratorInterface::class);
        $generator->expects(self::never())->method('generate');
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::never())->method('sendHtml');

        $command = new LoginRecoverCredentialsCommand(
            $repository,
            $mailer,
            $generator,
            $this->createMock(PasswordHasherInterface::class)
        );
        $this->configureCommand($command);
        $tester = new CommandTester($command);

        self::assertSame(2, $tester->execute(['--codnum' => 'invalid']));
        self::assertStringContainsString('Usuario no encontrado', $tester->getDisplay());
    }

    public function testReturnsInvalidForInactiveAdministrator(): void
    {
        $admin = $this->administrator(false);
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with('42')->willReturn($admin);
        $repository->expects(self::never())->method('update');
        $generator = $this->createMock(PasswordGeneratorInterface::class);
        $generator->expects(self::never())->method('generate');
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::never())->method('sendHtml');

        $command = new LoginRecoverCredentialsCommand(
            $repository,
            $mailer,
            $generator,
            $this->createMock(PasswordHasherInterface::class)
        );
        $this->configureCommand($command);
        $tester = new CommandTester($command);

        self::assertSame(2, $tester->execute(['--codnum' => '42']));
        self::assertStringContainsString('Usuario desactivado', $tester->getDisplay());
    }

    public function testGeneratesAndPersistsTemporaryPasswordBeforeSendingEmail(): void
    {
        $admin = $this->administrator(true);
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with('42')->willReturn($admin);
        $repository->expects(self::once())->method('update')->with($admin);
        $generator = $this->createMock(PasswordGeneratorInterface::class);
        $generator->expects(self::once())->method('generate')->with(16)->willReturn('temporaryPass123');
        $hasher = $this->createMock(PasswordHasherInterface::class);
        $hasher->expects(self::once())->method('hash')->with('temporaryPass123')->willReturn('hashed-temporary');
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::once())->method('sendHtml')->with(
            'ana@uimp.es',
            'Credenciales de acceso al Backoffice',
            self::callback(static function (string $html): bool {
                self::assertStringContainsString('Ana', $html);
                self::assertStringContainsString('ana@uimp.es', $html);
                self::assertStringContainsString('temporaryPass123', $html);
                return true;
            })
        )->willReturn(true);

        $command = new LoginRecoverCredentialsCommand($repository, $mailer, $generator, $hasher);
        $this->configureCommand($command, [
            'emails/backoffice/recuperar_password.html.twig' => '{{ administrador.nombre }}|{{ administrador.email }}|{{ passwordTemporal }}',
        ]);
        $tester = new CommandTester($command);

        self::assertSame(0, $tester->execute(['--codnum' => '42']));
        self::assertStringContainsString('Correo enviado', $tester->getDisplay());
        self::assertSame('hashed-temporary', $admin->getTemporaryPasswordHash());
        self::assertTrue($admin->mustChangePassword());
        self::assertGreaterThan(
            (new \DateTime('+23 hours 59 minutes'))->getTimestamp(),
            $admin->getTemporaryPasswordExpiresAt()->getTimestamp()
        );
    }

    private function administrator(bool $active): Administrador
    {
        return new Administrador('42', 'Ana', 'ana@uimp.es', 'old-hash', new \DateTime(), false, $active);
    }
}
