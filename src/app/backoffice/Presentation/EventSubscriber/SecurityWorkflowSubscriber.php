<?php

namespace Backoffice\Presentation\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\RequestContext;
use Backoffice\Presentation\Session\BackofficeSessionService;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;

class SecurityWorkflowSubscriber implements EventSubscriberInterface
{
    
    /** @var RequestContext */
    private $requestContext;

    /** @var PeriodoRepositoryInterface */
    private $periodos;

    public function __construct(RequestContext $requestContext, PeriodoRepositoryInterface $periodos)
    {
        $this->requestContext = $requestContext;
        $this->periodos = $periodos;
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

        $session = $event->getRequest()->getSession();

        $sessionService = new BackofficeSessionService($session);

        // Controladores públicos → permitidos sin autenticación
        $controllerClass = get_class($controller[0]);
        if (in_array($controllerClass, BackofficeSecurityConfig::publicControllers(), true)) 
        {
            return;
        }

        // Controladores privados → permitidos con autenticación
        if ($sessionService->getSessionData()->isPasswordChangeRequired()) 
        {
            $baseUrl = $this->requestContext->getBaseUrl();
            $event->setController(function () use ($baseUrl) {
                return new RedirectResponse($baseUrl . '/password/nuevo');
            });
            return;
        }

        if (!$sessionService->getSessionData()->isAuthenticated())
        {
            $baseUrl = $this->requestContext->getBaseUrl();
            $event->setController(function () use ($baseUrl) 
            {
                return new RedirectResponse($baseUrl . '/logout');
            });
            return;
        }
        
        // si no hay periodo creados mostramos el panel
        $route = (string) $event->getRequest()->attributes->get('_route', '');
        $selectedId = trim((string) $sessionService->getSelectedPeriodoCodnum());
        if ($selectedId !== '' && trim((string) $sessionService->getSelectedPeriodoAnyoAcademico()) !== '') {
            $periodo = $this->periodos->findById($selectedId);
            if ($periodo === null) {
                $sessionService->setSelectedPeriodoCodnum(null);
                $sessionService->setSelectedPeriodoAnyoAcademico(null);
            } elseif ($periodo->getAnyoAcademico() !== $sessionService->getSelectedPeriodoAnyoAcademico()) {
                $sessionService->setSelectedPeriodoAnyoAcademico($periodo->getAnyoAcademico());
            }
        }
        $allowed = ['backoffice/panel', 'backoffice/panel/periodo-seleccionar', 'backoffice/periodos/crear', 'backoffice/perfil'];
        if (!in_array($route, $allowed, true)
            && (trim((string) $sessionService->getSelectedPeriodoCodnum()) === ''
                || trim((string) $sessionService->getSelectedPeriodoAnyoAcademico()) === '')) {
            $baseUrl = $this->requestContext->getBaseUrl();
            $event->setController(function () use ($baseUrl) {
                return new RedirectResponse($baseUrl . '/panel');
            });
        }
        
    }
}
