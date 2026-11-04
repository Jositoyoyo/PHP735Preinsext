<?php

namespace Tests\Console\Integration\Preinsext;

use Console\Preinsext\SolicitudRegistroEnviarEmailCommand;
use Preinsext\Domain\Entity\Solicitud;
use Tests\Console\Integration\Support\ConsoleCommandIntegrationTestCase;

class SolicitudRegistroEnviarEmailCommandIntegrationTest extends ConsoleCommandIntegrationTestCase
{
    public function testConsoleRunUsesRealTemplateAndTranslationWithCapturedMailer(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->solicitudRepository($solicitud, '42');
        $mailer = $this->recordingMailer();
        $command = new SolicitudRegistroEnviarEmailCommand($repository, $mailer);

        $tester = $this->runConsoleCommand($command, ['--codnum' => '42']);

        self::assertSame(0, $tester->getStatusCode());
        self::assertStringContainsString('Correo enviado', $tester->getDisplay());
        self::assertCount(1, $mailer->messages);
        self::assertSame('ana@example.test', $mailer->messages[0]['to']);
        self::assertSame('Se ha registrado su solicitud con éxito', $mailer->messages[0]['subject']);
        self::assertStringContainsString('Se ha registrado su solicitud', $mailer->messages[0]['html']);
        self::assertStringContainsString('REF-42', $mailer->messages[0]['html']);
    }

    public function testConsoleRunRejectsMissingCodeWithoutSendingEmail(): void
    {
        $mailer = $this->recordingMailer();
        $command = new SolicitudRegistroEnviarEmailCommand(
            $this->solicitudRepository($this->solicitud(), '42'),
            $mailer
        );

        $tester = $this->runConsoleCommand($command, []);

        self::assertSame(2, $tester->getStatusCode());
        self::assertStringContainsString('obligatorio y debe ser numerico', $tester->getDisplay());
        self::assertSame([], $mailer->messages);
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
