<?php

namespace Preinsext\Presentation\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class PageTitleSubscriber implements EventSubscriberInterface
{
    /** @var TranslatorInterface */
    private $translator;
    /** @var Environment */
    private $twig;
    /** @var string */
    private $defaultMessage = 'page.default_title';

    public function __construct(TranslatorInterface $translator, Environment $twig)
    {
        $this->translator = $translator;
        $this->twig = $twig;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER => ['onKernelController', 0],
        ];
    }

    public function onKernelController(ControllerEvent $event): void
    {
        $request = $event->getRequest();

        // Clave de traducción de la página
        $translationKey = $request->attributes->get('locale', $this->defaultMessage);

        // Aquí indicamos el domain correcto, 'page' en tu caso
        $locale = $request->getLocale();
        $title  = $this->translator->trans($translationKey, [], null, $locale);

        // Variable global Twig disponible en todas las vistas
        $this->twig->addGlobal('page_title', $title);
    }
}
