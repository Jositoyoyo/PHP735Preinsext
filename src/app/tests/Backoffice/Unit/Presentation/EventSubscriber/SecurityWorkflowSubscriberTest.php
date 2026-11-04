<?php

namespace Tests\Backoffice\Unit\Presentation\EventSubscriber;

use Backoffice\Presentation\Controller\Panel\PanelViewController;
use Backoffice\Presentation\Controller\Security\AdministradorLoginFormController;
use Backoffice\Presentation\EventSubscriber\SecurityWorkflowSubscriber;
use Backoffice\Presentation\Session\AdminSessionData;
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
    public function testPublicLoginControllerIsNotRedirectedWithoutAuthentication(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(AdministradorLoginFormController::class), false);
        $originalController = $event->getController();

        (new SecurityWorkflowSubscriber(new RequestContext()))->onController($event);

        self::assertSame($originalController, $event->getController());
    }

    public function testPrivateControllerRedirectsToLogoutWhenNotAuthenticated(): void
    {
        $context = new RequestContext();
        $context->setBaseUrl('/backoffice/index.php');
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), false);

        (new SecurityWorkflowSubscriber($context))->onController($event);

        $response = call_user_func($event->getController());

        self::assertInstanceOf(RedirectResponse::class, $response);
        self::assertSame('/backoffice/index.php/logout', $response->getTargetUrl());
    }

    public function testPrivateControllerContinuesWhenAuthenticated(): void
    {
        $event = $this->controllerEvent($this->controllerWithoutConstructor(PanelViewController::class), true);
        $originalController = $event->getController();

        (new SecurityWorkflowSubscriber(new RequestContext()))->onController($event);

        self::assertSame($originalController, $event->getController());
    }

    private function controllerEvent(object $controller, bool $authenticated): ControllerEvent
    {
        $request = Request::create('/panel');
        $request->setSession($this->session($authenticated));

        return new ControllerEvent(
            $this->createMock(HttpKernelInterface::class),
            [$controller, '__invoke'],
            $request,
            HttpKernelInterface::MAIN_REQUEST
        );
    }

    private function session(bool $authenticated): Session
    {
        $session = new Session(new MockArraySessionStorage());
        $data = AdminSessionData::empty();
        $data->setAuthenticated($authenticated);
        $session->set('backoffice_session', $data);

        return $session;
    }

    private function controllerWithoutConstructor(string $className): object
    {
        return (new \ReflectionClass($className))->newInstanceWithoutConstructor();
    }
}
