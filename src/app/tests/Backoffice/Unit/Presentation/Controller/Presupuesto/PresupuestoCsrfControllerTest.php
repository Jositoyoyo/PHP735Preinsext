<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\CreateDraft\CreateDraftPresupuestoUseCase;
use Backoffice\Application\UseCase\Presupuesto\UpdateDraft\UpdateDraftPresupuestoUseCase;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoCreateDraftController;
use Backoffice\Presentation\Controller\Presupuesto\PresupuestoUpdateController;
use Backoffice\Presentation\Session\AdminSessionData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class PresupuestoCsrfControllerTest extends TestCase
{
    public function testCreateDoesNotInvokeUseCaseWithInvalidCsrf(): void
    {
        $useCase = $this->createMock(CreateDraftPresupuestoUseCase::class);
        $useCase->expects(self::never())->method('execute');
        $controller = new PresupuestoCreateDraftController($useCase);
        $this->configureInvalidCsrf($controller);

        $request = new Request([], [], ['solicitudId' => 10]);
        self::assertTrue($controller($request)->isRedirect());
    }

    public function testUpdateDoesNotInvokeUseCaseWithInvalidCsrf(): void
    {
        $useCase = $this->createMock(UpdateDraftPresupuestoUseCase::class);
        $useCase->expects(self::never())->method('execute');
        $controller = new PresupuestoUpdateController($useCase);
        $this->configureInvalidCsrf($controller);

        $request = new Request([], [], ['id' => 1]);
        self::assertTrue($controller($request)->isRedirect());
    }

    public function testUpdateDisplaysUnavailableRateMessage(): void
    {
        $useCase = $this->createMock(UpdateDraftPresupuestoUseCase::class);
        $useCase->expects(self::once())->method('execute')->willThrowException(
            new InvalidPresupuestoException('backoffice.presupuestos.messages.rate_unavailable')
        );
        $controller = new PresupuestoUpdateController($useCase);
        $this->configureInvalidCsrf($controller);
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('isTokenValid')->willReturn(true);
        $controller->setCsrfTokenManager($csrf);
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setAdminId('2');
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);

        $request = new Request([], ['_token' => 'valid', 'lineas' => []], ['id' => 1]);
        self::assertTrue($controller($request)->isRedirect('/redirect'));
        self::assertSame(
            ['backoffice.presupuestos.messages.rate_unavailable'],
            $session->getFlashBag()->get('danger')
        );
    }

    private function configureInvalidCsrf($controller): void
    {
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('isTokenValid')->willReturn(false);
        $controller->setCsrfTokenManager($csrf);
        $controller->setSession(new Session(new MockArraySessionStorage()));

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);

        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->willReturn('/redirect');
        $controller->setUrlGenerator($urlGenerator);
    }
}
