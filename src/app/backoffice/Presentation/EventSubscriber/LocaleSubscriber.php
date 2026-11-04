<?php

namespace Backoffice\Presentation\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Translation\Translator;

class LocaleSubscriber implements EventSubscriberInterface
{
    /** @var SessionInterface */
    private $session;

    /** @var string */
    private $defaultLocale;

    /** @var Translator */
    private $translator;

    public function __construct(SessionInterface $session, string $defaultLocale, Translator $translator)
    {
        $this->session = $session;
        $this->defaultLocale = $defaultLocale;
        $this->translatorlator = $translator;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onRequest', 100],
        ];
    }

    public function onRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $locale = $request->query->get('locale')
            ?? $request->request->get('locale')
            ?? $this->session->get('_backoffice_locale')
            ?? $this->defaultLocale;

        $this->session->set('_backoffice_locale', $locale);
        $request->setLocale($locale);
        $this->translatorlator->setLocale($locale);
    }
}
