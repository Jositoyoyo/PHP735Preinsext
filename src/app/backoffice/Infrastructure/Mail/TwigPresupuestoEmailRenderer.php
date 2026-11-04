<?php

namespace Backoffice\Infrastructure\Mail;

use Backoffice\Application\Abstractions\Mail\PresupuestoEmailRendererInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class TwigPresupuestoEmailRenderer implements PresupuestoEmailRendererInterface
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

    public function render(Presupuesto $presupuesto, ?string $note): array
    {
        $locale = $presupuesto->getIdioma();
        return [
            'subject' => $this->translator->trans(
                'backoffice.presupuestos.email.subject',
                ['%numero%' => $presupuesto->getNumero()],
                'messages',
                $locale
            ),
            'html' => $this->twig->render('@backoffice/pages/presupuesto/email/index.html.twig', [
                'presupuesto' => $presupuesto,
                'nota' => $note,
                'locale' => $locale,
            ]),
        ];
    }
}
