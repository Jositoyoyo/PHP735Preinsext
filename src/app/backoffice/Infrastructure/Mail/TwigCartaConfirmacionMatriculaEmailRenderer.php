<?php

namespace Backoffice\Infrastructure\Mail;

use Backoffice\Application\Abstractions\Mail\CartaConfirmacionMatriculaEmailRendererInterface;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class TwigCartaConfirmacionMatriculaEmailRenderer implements CartaConfirmacionMatriculaEmailRendererInterface
{
    /** @var Environment */
    private $twig;
    /** @var TranslatorInterface */
    private $translator;

    public function __construct(Environment $twig, TranslatorInterface $translator)
    {
        $this->twig = $twig;
        $this->translator = $translator;
    }

    public function render(SolicitudDetailReadModel $solicitud, ?string $note): array
    {
        $locale = strtolower(trim((string) $solicitud->getIdiomaFormulario())) === 'en' ? 'en' : 'es';

        return [
            'subject' => $this->translator->trans(
                'app.solicitudes.recibos.email.subject',
                [],
                'messages',
                $locale
            ),
            'html' => $this->twig->render('@backoffice/pages/recibo/email/index.html.twig', [
                'solicitud' => $solicitud,
                'nota' => $note,
                'locale' => $locale,
            ]),
        ];
    }
}
