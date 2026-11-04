<?php

namespace Tests\Console\Unit\Preinsext;

use Base\Shared\Contract\Email\MailerInterface;
use Console\Preinsext\SolicitudRegistroEnviarEmailCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\Console\Unit\Support\ConsoleCommandUnitTestCase;

class SolicitudRegistroEnviarEmailCommandTest extends ConsoleCommandUnitTestCase
{
    public function testRejectsMissingOrNonNumericSolicitudCode(): void
    {
        foreach ([[], ['--codnum' => 'abc']] as $input) {
            $repository = $this->createMock(SolicitudRepositoryInterface::class);
            $repository->expects(self::never())->method('findOneByCodnum');
            $mailer = $this->createMock(MailerInterface::class);
            $mailer->expects(self::never())->method('sendHtml');
            $command = new SolicitudRegistroEnviarEmailCommand($repository, $mailer);
            $this->configureCommand($command);
            $tester = new CommandTester($command);

            self::assertSame(2, $tester->execute($input));
            self::assertStringContainsString('obligatorio y debe ser numerico', $tester->getDisplay());
        }
    }

    public function testReturnsInvalidWhenSolicitudDoesNotExist(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())->method('findOneByCodnum')->with('404')->willReturn(null);
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::never())->method('sendHtml');
        $command = new SolicitudRegistroEnviarEmailCommand($repository, $mailer);
        $this->configureCommand($command);
        $tester = new CommandTester($command);

        self::assertSame(2, $tester->execute(['--codnum' => '404']));
        self::assertStringContainsString('No existe la solicitud indicada', $tester->getDisplay());
    }

    public function testSendsRenderedRegistrationEmailToSolicitudEmail(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())->method('findOneByCodnum')->with('42')->willReturn($solicitud);
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::once())->method('sendHtml')->with(
            'ana@example.test',
            'Registration subject',
            'Registration reference: REF-42'
        )->willReturn(true);
        $command = new SolicitudRegistroEnviarEmailCommand($repository, $mailer);
        $this->configureCommand($command, [
            'emails/preinsext/registro_solicitud.html.twig' => 'Registration reference: {{ solicitud.referencia }}',
        ]);
        $tester = new CommandTester($command);

        self::assertSame(0, $tester->execute(['--codnum' => '42', '--lang' => 'en']));
        self::assertStringContainsString('Correo enviado', $tester->getDisplay());
    }

    private function solicitud(): Solicitud
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-42');
        $solicitud->setDatosPersonales(
            'Ana', 'Lopez', 'D', '2000-01-01', 'ES', 'Estudiante', 'Calle Mayor',
            'ES', '28', '28001', '+34', '910000000', '+34', '600000000',
            'ana@example.test', 'B2', 'S', '2', 'web'
        );

        return $solicitud;
    }
}
