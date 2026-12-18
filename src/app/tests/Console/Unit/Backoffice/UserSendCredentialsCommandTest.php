<?php

namespace Tests\Console\Unit\Backoffice;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;
use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Base\Shared\Contract\Email\MailerInterface;
use Console\Backoffice\UserSendCredentialsCommand;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\Console\Unit\Support\ConsoleCommandUnitTestCase;

class UserSendCredentialsCommandTest extends ConsoleCommandUnitTestCase
{
    /** @dataProvider invalidIds */
    public function testRejectsInvalidIdWithoutAccessingServices(array $input): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::never())->method('findById');
        $tester = $this->tester($repository, $this->createMock(MailerInterface::class));
        self::assertSame(2, $tester->execute($input));
        self::assertStringContainsString('entero positivo', $tester->getDisplay());
    }

    public function invalidIds(): array
    {
        return ['missing' => [[]], 'text' => [['--id' => 'abc']], 'zero' => [['--id' => '0']], 'negative' => [['--id' => '-2']]];
    }

    /** @dataProvider unavailableAdministrators */
    public function testRejectsUnavailableAdministrator(?Administrador $admin, string $message): void
    {
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with('42')->willReturn($admin);
        $repository->expects(self::never())->method('update');
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::never())->method('sendHtml');
        $generator = $this->createMock(PasswordGeneratorInterface::class);
        $generator->expects(self::never())->method('generate');
        $tester = $this->tester($repository, $mailer, $generator);
        self::assertSame(2, $tester->execute(['--id' => '42']));
        self::assertStringContainsString($message, $tester->getDisplay());
    }

    public function unavailableAdministrators(): array
    {
        return [
            'missing' => [null, 'Usuario no encontrado'],
            'inactive' => [new Administrador('42', 'Ana', 'ana@example.test', 'old', new \DateTime(), false, false), 'Usuario desactivado'],
        ];
    }

    /** @dataProvider mailResults */
    public function testPersistsTemporaryPasswordAndReportsMailResult(bool $sent, int $status): void
    {
        $admin = new Administrador('42', 'Ana', 'ana@example.test', 'old', new \DateTime());
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->expects(self::once())->method('findById')->with('42')->willReturn($admin);
        $repository->expects(self::once())->method('update')->with($admin);
        $generator = $this->createMock(PasswordGeneratorInterface::class);
        $generator->expects(self::once())->method('generate')->with(16)->willReturn('temporaryPass123');
        $hasher = $this->createMock(PasswordHasherInterface::class);
        $hasher->expects(self::once())->method('hash')->with('temporaryPass123')->willReturn('hashed-temporary');
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::once())->method('sendHtml')->with(
            'ana@example.test',
            'Credenciales de acceso al Backoffice',
            self::callback(static function (string $html) use ($admin): bool {
                return $admin->getTemporaryPasswordHash() === 'hashed-temporary'
                    && $html === 'Ana|ana@example.test|temporaryPass123';
            })
        )->willReturn($sent);
        $before = time();
        $tester = $this->tester($repository, $mailer, $generator, $hasher);
        self::assertSame($status, $tester->execute(['--id' => '42']));
        self::assertStringContainsString($sent ? 'Credenciales de acceso enviadas' : 'No se ha podido enviar', $tester->getDisplay());
        self::assertSame('hashed-temporary', $admin->getTemporaryPasswordHash());
        self::assertTrue($admin->mustChangePassword());
        self::assertGreaterThanOrEqual($before + 86400, $admin->getTemporaryPasswordExpiresAt()->getTimestamp());
        self::assertLessThanOrEqual(time() + 86400, $admin->getTemporaryPasswordExpiresAt()->getTimestamp());
    }

    public function mailResults(): array
    {
        return ['sent' => [true, 0], 'failed' => [false, 1]];
    }

    private function tester(
        AdministradorRepositoryInterface $repository,
        MailerInterface $mailer,
        ?PasswordGeneratorInterface $generator = null,
        ?PasswordHasherInterface $hasher = null
    ): CommandTester {
        $command = new UserSendCredentialsCommand(
            $repository,
            $mailer,
            $generator ?: $this->createMock(PasswordGeneratorInterface::class),
            $hasher ?: $this->createMock(PasswordHasherInterface::class)
        );
        $this->configureCommand($command, [
            'emails/backoffice/recuperar_password.html.twig' => '{{ administrador.nombre }}|{{ administrador.email }}|{{ passwordTemporal }}',
        ]);
        return new CommandTester($command);
    }
}
