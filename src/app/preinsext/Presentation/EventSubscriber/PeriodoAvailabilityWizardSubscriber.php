<?php

namespace Preinsext\Presentation\EventSubscriber;

use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\RequestContext;

class PeriodoAvailabilityWizardSubscriber implements EventSubscriberInterface
{
    
    /** @var RequestContext */
    private $requestContext;
    /** @var IPeriodoAcademicoAvailabilityService */
    private $periodoAcademicoAvailabilityService;

    public function __construct(RequestContext $requestContext, IPeriodoAcademicoAvailabilityService $periodoAcademicoAvailabilityService) 
    {
        $this->requestContext = $requestContext;
        $this->periodoAcademicoAvailabilityService = $periodoAcademicoAvailabilityService;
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

        $route = (string) $event->getRequest()->attributes->get('_route', '');
        if ($route === '' || !in_array($route, self::protectedRoutes(), true)) {
            return;
        }

        if ($this->periodoAcademicoAvailabilityService->canCreateNewSolicitudes()) {
            return;
        }

        if (!$event->getRequest()->hasSession()) {
            return;
        }

        /** @var SessionInterface $session */
        $session = $event->getRequest()->getSession();
        /** @var FlashBagInterface $flashBag */
        $flashBag = $session->getBag('flashes');
        $flashBag->add('warning', 'common.warning.wizard_closed_no_open_periods');

        $baseUrl = $this->requestContext->getBaseUrl();
        $event->setController(function () use ($baseUrl) {
            return new RedirectResponse($baseUrl . '/home');
        });
    }

    private static function protectedRoutes(): array
    {
        return [
            'preinsext.solicitud.nueva',
            'preinsext.solicitud.continuar',
            'preinsext.solicitud.tipo-curso',
            'preinsext.solicitud.curso-cuce',
            'preinsext.solicitud.curso-cefe',
            'preinsext.solicitud.alojamiento',
            'preinsext.solicitud.datos-personales',
            'preinsext.solicitud.documentacion',
            'preinsext.solicitud.registrar',
        ];
    }
}
