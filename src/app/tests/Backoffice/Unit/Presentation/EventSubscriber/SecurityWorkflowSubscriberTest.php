<?php

namespace Tests\Backoffice\Unit\Presentation\EventSubscriber;

use Backoffice\Presentation\Controller\Panel\PanelViewController;
use Backoffice\Presentation\Controller\Security\AdministradorLoginFormController;
use Backoffice\Presentation\Controller\Security\AdministradorLogoutController;
use Backoffice\Presentation\EventSubscriber\SecurityWorkflowSubscriber;
use Backoffice\Presentation\Session\AdminSessionData;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Routing\RequestContext;

class SecurityWorkflowSubscriberTest extends TestCase
{
    /** @dataProvider restrictedRequests */
    public function testMissingPeriodRedirectsRestrictedRoutes(string $route, string $method, ?string $id, ?string $year): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), true, $route, $id, $year, $method);
        $context = new RequestContext();
        $context->setBaseUrl('/backoffice.php');
        ($this->subscriber($context))->onController($event);
        self::assertSame('/backoffice.php/panel', call_user_func($event->getController())->getTargetUrl());
    }

    public function restrictedRequests(): array
    {
        return [['backoffice/cursos', 'GET', null, null], ['backoffice/tipos_curso/crear', 'POST', '1', ''], ['backoffice/periodos/editar', 'GET', '', '2026-27']];
    }

    /** @dataProvider allowedRoutes */
    public function testRoutesAvailableWithoutPeriod(string $route): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), true, $route);
        $original = $event->getController();
        ($this->subscriber(new RequestContext()))->onController($event);
        self::assertSame($original, $event->getController());
    }

    public function allowedRoutes(): array
    {
        return [['backoffice/panel'], ['backoffice/panel/periodo-seleccionar'], ['backoffice/periodos/crear'], ['backoffice/perfil']];
    }

    public function testRestrictedRouteAllowedWithSelectedPeriod(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), true, 'backoffice/cursos', '1', '2026-27');
        $original = $event->getController();
        ($this->subscriber(new RequestContext()))->onController($event);
        self::assertSame($original, $event->getController());
    }

    public function testPasswordChangeTakesPrecedenceOverPeriodSelection(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), true, 'backoffice/cursos');
        $event->getRequest()->getSession()->get('backoffice_session')->setPasswordChangeRequired(true);
        ($this->subscriber(new RequestContext()))->onController($event);
        self::assertSame('/password/nuevo', call_user_func($event->getController())->getTargetUrl());
    }

    public function testLogoutRemainsAvailableWithoutPeriod(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(AdministradorLogoutController::class), true, 'backoffice/salir');
        $original = $event->getController();
        ($this->subscriber(new RequestContext()))->onController($event);
        self::assertSame($original, $event->getController());
    }

    public function testPublicLoginControllerIsNotRedirectedWithoutAuthentication(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(AdministradorLoginFormController::class), false);
        $originalController = $event->getController();

        ($this->subscriber(new RequestContext()))->onController($event);

        self::assertSame($originalController, $event->getController());
    }

    public function testPrivateControllerRedirectsToLogoutWhenNotAuthenticated(): void
    {
        $context = new RequestContext();
        $context->setBaseUrl('/backoffice/index.php');
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), false);

        ($this->subscriber($context))->onController($event);

        $response = call_user_func($event->getController());

        self::assertInstanceOf(RedirectResponse::class, $response);
        self::assertSame('/backoffice/index.php/logout', $response->getTargetUrl());
    }

    public function testPrivateControllerContinuesWhenAuthenticated(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), true);
        $originalController = $event->getController();

        ($this->subscriber(new RequestContext()))->onController($event);

        self::assertSame($originalController, $event->getController());
    }

    public function testSelectedYearIsRefreshedFromDatabase(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), true, 'backoffice/cursos', '1', '2022-23');
        $this->subscriber(new RequestContext())->onController($event);
        self::assertSame('2026-27', $event->getRequest()->getSession()->get('backoffice_session')->getSelectedPeriodoAnyoAcademico());
    }

    private function subscriber(RequestContext $context): SecurityWorkflowSubscriber
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->method('findById')->willReturn(new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false));
        return new SecurityWorkflowSubscriber($context, $repository);
    }

    private function controllerEvent(object $controller, bool $authenticated, string $route = 'backoffice/panel', ?string $id = null, ?string $year = null, string $method = 'GET'): ControllerEvent
    {
        $request = Request::create('/panel', $method);
        $request->attributes->set('_route', $route);
        $request->setSession($this->session($authenticated, $id, $year));

        return new ControllerEvent(
            $this->createMock(HttpKernelInterface::class),
            [$controller, '__invoke'],
            $request,
            HttpKernelInterface::MAIN_REQUEST
        );
    }

    private function session(bool $authenticated, ?string $id, ?string $year): Session
    {
        $session = new Session(new MockArraySessionStorage());
        $data = AdminSessionData::empty();
        $data->setAuthenticated($authenticated);
        $data->setSelectedPeriodoCodnum($id);
        $data->setSelectedPeriodoAnyoAcademico($year);
        $session->set('backoffice_session', $data);

        return $session;
    }

    private function controllerWithoutConstructor(string $className): object
    {
        return (new \ReflectionClass($className))->newInstanceWithoutConstructor();
    }
}
