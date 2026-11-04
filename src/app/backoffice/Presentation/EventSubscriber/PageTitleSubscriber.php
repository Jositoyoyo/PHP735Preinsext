<?php

namespace Backoffice\Presentation\EventSubscriber;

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
        $this->translatorlator = $translator;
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
        $translationKey = $request->attributes->get('locale', $this->defaultMessage);
        $title = $this->translatorlator->trans($translationKey, [], null, $request->getLocale());

        $this->twig->addGlobal('page_title', $title);
    }
}
