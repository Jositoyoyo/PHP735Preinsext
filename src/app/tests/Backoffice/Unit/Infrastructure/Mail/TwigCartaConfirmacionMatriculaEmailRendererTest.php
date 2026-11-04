<?php

namespace Tests\Backoffice\Unit\Infrastructure\Mail;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Infrastructure\Mail\TwigCartaConfirmacionMatriculaEmailRenderer;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class TwigCartaConfirmacionMatriculaEmailRendererTest extends TestCase
{
    public function testUsesTheApplicationLanguageForSubjectAndTemplate(): void
    {
        $solicitud = $this->createMock(SolicitudDetailReadModel::class);
        $solicitud->method('getIdiomaFormulario')->willReturn('en');
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->expects(self::once())->method('trans')->with(
            'app.solicitudes.recibos.email.subject', [], 'messages', 'en'
        )->willReturn('Enrollment confirmation letter');
        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())->method('render')->with(
            '@backoffice/pages/recibo/email/index.html.twig',
            ['solicitud' => $solicitud, 'nota' => 'Welcome', 'locale' => 'en']
        )->willReturn('<p>Welcome</p>');

        $mail = (new TwigCartaConfirmacionMatriculaEmailRenderer($twig, $translator))
            ->render($solicitud, 'Welcome');

        self::assertSame('Enrollment confirmation letter', $mail['subject']);
        self::assertSame('<p>Welcome</p>', $mail['html']);
    }
}
