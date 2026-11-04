<?php

namespace Preinsext\Presentation\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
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
        $this->translator = $translator;
    }

    public static function getSubscribedEvents(): array
    {
        // Priority alto para ejecutarse antes de otros subscribers
        return [
            KernelEvents::REQUEST => ['onRequest', 100],
        ];
    }

    public function onRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) 
        {
            return;
        }

        $request = $event->getRequest();

        $locale  = $request->query->get('locale') 
            ?? $this->session->get('_locale') 
            ?? $this->defaultLocale;
            
        $this->session->set('_locale', $locale);
        $request->setLocale($locale);
        $this->translator->setLocale($locale);

    }
}