<?php

namespace Tests\Preinsext\Unit\Presentation\EventSubscriber;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Presentation\EventSubscriber\PeriodoAvailabilityWizardSubscriber;
use Preinsext\Presentation\EventSubscriber\SecurityWorkflowSubscriber;
use Preinsext\Presentation\Session\SessionData;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\RequestContext;

class WorkflowSubscribersTest extends TestCase
{
    public function testClosedWizardRedirectsProtectedRouteAndAddsFlashMessage(): void
    {
        $session = new Session(new MockArraySessionStorage());
        $request = Request::create('/');
        $request->setSession($session);
        $request->attributes->set('_route', 'preinsext.solicitud.nueva');
        $event = $this->controllerEvent($request);
        $availability = $this->createMock(IPeriodoAcademicoAvailabilityService::class);
        $availability->expects(self::once())->method('canCreateNewSolicitudes')->willReturn(false);
        $context = new RequestContext();
        $context->setBaseUrl('/app/index.php');

        (new PeriodoAvailabilityWizardSubscriber($context, $availability))->onController($event);

        $response = ($event->getController())();
        self::assertInstanceOf(RedirectResponse::class, $response);
        self::assertSame('/app/index.php/home', $response->getTargetUrl());
        self::assertSame(['common.warning.wizard_closed_no_open_periods'], $session->getFlashBag()->get('warning'));
    }

    public function testWizardSubscriberSkipsOpenPeriodsSubrequestsAndUnprotectedRoutes(): void
    {
        $availability = $this->createMock(IPeriodoAcademicoAvailabilityService::class);
        $availability->expects(self::once())->method('canCreateNewSolicitudes')->willReturn(true);
        $subscriber = new PeriodoAvailabilityWizardSubscriber(new RequestContext(), $availability);
        $controller = static function (): void {};

        $openRequest = Request::create('/');
        $openRequest->attributes->set('_route', 'preinsext.solicitud.registrar');
        $openEvent = $this->controllerEvent($openRequest, $controller);
        $subscriber->onController($openEvent);
        self::assertSame($controller, $openEvent->getController());

        $unprotected = Request::create('/');
        $unprotected->attributes->set('_route', 'preinsext.index');
        $unprotectedEvent = $this->controllerEvent($unprotected, $controller);
        $subscriber->onController($unprotectedEvent);
        self::assertSame($controller, $unprotectedEvent->getController());

        $subRequest = Request::create('/');
        $subRequest->attributes->set('_route', 'preinsext.solicitud.nueva');
        $subEvent = $this->controllerEvent($subRequest, $controller, HttpKernelInterface::SUB_REQUEST);
        $subscriber->onController($subEvent);
        self::assertSame($controller, $subEvent->getController());
    }

    public function testPrivateWorkflowRedirectsUnauthenticatedUsersButAllowsPublicAndLoggedInRoutes(): void
    {
        $context = new RequestContext();
        $context->setBaseUrl('/app');
        $subscriber = new SecurityWorkflowSubscriber($context);
        $controller = [new WorkflowSubscriberController(), 'handle'];

        $privateSession = new Session(new MockArraySessionStorage());
        $privateRequest = Request::create('/');
        $privateRequest->setSession($privateSession);
        $privateRequest->attributes->set('_route', 'preinsext.solicitud.detalles');
        $privateEvent = $this->controllerEvent($privateRequest, $controller);
        $subscriber->onController($privateEvent);
        $response = ($privateEvent->getController())();
        self::assertInstanceOf(RedirectResponse::class, $response);
        self::assertSame('/app/logout', $response->getTargetUrl());
        self::assertSame(['common.session.debe_iniciar_sesion'], $privateSession->getFlashBag()->get('warning'));

        $publicRequest = Request::create('/');
        $publicRequest->setSession(new Session(new MockArraySessionStorage()));
        $publicRequest->attributes->set('_route', 'preinsext.index');
        $publicEvent = $this->controllerEvent($publicRequest, $controller);
        $subscriber->onController($publicEvent);
        self::assertSame($controller, $publicEvent->getController());

        $loggedSession = new Session(new MockArraySessionStorage());
        $data = SessionData::emtpy();
        $data->setAcceso(true);
        $loggedSession->set('preinsext', $data);
        $loggedRequest = Request::create('/');
        $loggedRequest->setSession($loggedSession);
        $loggedRequest->attributes->set('_route', 'preinsext.solicitud.detalles');
        $loggedEvent = $this->controllerEvent($loggedRequest, $controller);
        $subscriber->onController($loggedEvent);
        self::assertSame($controller, $loggedEvent->getController());
    }

    public function testSecuritySubscriberIgnoresNonCallableAndSubrequestEvents(): void
    {
        $subscriber = new SecurityWorkflowSubscriber(new RequestContext());
        $request = Request::create('/');
        $request->setSession(new Session(new MockArraySessionStorage()));
        $stringController = $this->controllerEvent($request, 'strlen');
        $subscriber->onController($stringController);
        self::assertSame('strlen', $stringController->getController());

        $subRequestEvent = $this->controllerEvent($request, [new WorkflowSubscriberController(), 'handle'], HttpKernelInterface::SUB_REQUEST);
        $subscriber->onController($subRequestEvent);
        self::assertIsArray($subRequestEvent->getController());
    }

    private function controllerEvent(Request $request, $controller = null, int $requestType = HttpKernelInterface::MAIN_REQUEST): ControllerEvent
    {
        return new ControllerEvent(
            $this->createMock(KernelInterface::class),
            $controller ?? static function (): void {},
            $request,
            $requestType
        );
    }
}

class WorkflowSubscriberController
{
    public function handle(): void
    {
    }
}
