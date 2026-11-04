<?php

namespace Preinsext\Presentation\EventSubscriber;

use Preinsext\Presentation\Session\PreinsextSessionService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\RequestContext;

class SecurityWorkflowSubscriber implements EventSubscriberInterface
{
    /** @var RequestContext */
    private $requestContext;

    public function __construct(RequestContext $requestContext)
    {
        $this->requestContext = $requestContext;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER => 'onController',
        ];
    }

    public function onController(ControllerEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $controller = $event->getController();
        if (!is_array($controller)) {
            return;
        }

        /** @var SessionInterface $session */
        $session = $event->getRequest()->getSession();
        $sessionService = new PreinsextSessionService($session);

        $route = (string) $event->getRequest()->attributes->get('_route', '');
        if ($route !== '' && in_array($route, self::publicRoutes(), true)) 
        {
            return;
        }

        // Controladores privados -> permitidos con autenticacion
        if (!$sessionService->isAcceso()) 
        {
             /** @var FlashBagInterface $flashBag */
            $flashBag = $session->getBag('flashes');
            $flashBag->add('warning', 'common.session.debe_iniciar_sesion');

            $baseUrl = $this->requestContext->getBaseUrl();
            $event->setController(function () use ($baseUrl) {
                return new RedirectResponse($baseUrl . '/logout');
            });
        }
    }

    private static function publicRoutes(): array
    {
        return [
            'preinsext.index',
            'preinsext.logout',
            'preinsext.error',
        ];
    }
}
