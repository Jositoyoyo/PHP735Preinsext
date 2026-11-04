<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Tasa\Delete\DeleteTasaUseCase;
use Backoffice\Presentation\Abstractions\Session\AdminSessionServiceInterface;
use Backoffice\Presentation\Controller\Tasa\TasaDeleteController;
use Backoffice\Presentation\Security\BackofficeActionGuard;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class TasaDeleteControllerTest extends TestCase
{
    public function testInvalidCsrfDoesNotReachUseCase(): void
    {
        $useCase = $this->createMock(DeleteTasaUseCase::class);
        $useCase->expects(self::never())->method('execute');
        list($controller, $session) = $this->controller($useCase, true, false, 'backoffice/tasas');

        $response = $controller($this->request());

        self::assertTrue($response->isRedirect('/backoffice/tasas'));
        self::assertSame(
            ['backoffice.tasas.messages.forbidden'],
            $session->getFlashBag()->peek('danger')
        );
    }

    public function testNonSuperUserDoesNotReachUseCase(): void
    {
        $useCase = $this->createMock(DeleteTasaUseCase::class);
        $useCase->expects(self::never())->method('execute');
        list($controller, $session) = $this->controller($useCase, false, true, 'backoffice/panel');

        $response = $controller($this->request());

        self::assertTrue($response->isRedirect('/backoffice/panel'));
        self::assertSame(
            ['backoffice.tasas.messages.forbidden'],
            $session->getFlashBag()->peek('danger')
        );
    }

    public function testAuthorizedRequestExecutesWithNormalizedIdAndReportsSuccess(): void
    {
        $useCase = $this->createMock(DeleteTasaUseCase::class);
        $useCase->expects(self::once())
            ->method('execute')
            ->with('12')
            ->willReturn(Result::ok(null, 'backoffice.tasas.messages.deleted'));
        list($controller, $session) = $this->controller($useCase, true, true, 'backoffice/tasas');

        $response = $controller($this->request(' 12 '));

        self::assertTrue($response->isRedirect('/backoffice/tasas'));
        self::assertSame(
            ['backoffice.tasas.messages.deleted'],
            $session->getFlashBag()->peek('success')
        );
    }

    public function testAuthorizedRequestReportsUseCaseFailure(): void
    {
        $useCase = $this->createMock(DeleteTasaUseCase::class);
        $useCase->method('execute')
            ->willReturn(Result::notFound('backoffice.tasas.messages.not_found'));
        list($controller, $session) = $this->controller($useCase, true, true, 'backoffice/tasas');

        $response = $controller($this->request());

        self::assertTrue($response->isRedirect('/backoffice/tasas'));
        self::assertSame(
            ['backoffice.tasas.messages.not_found'],
            $session->getFlashBag()->peek('danger')
        );
    }

    private function request(string $id = '12'): Request
    {
        $request = Request::create('/tasas/' . trim($id) . '/eliminar', 'POST', ['_token' => 'token']);
        $request->attributes->set('id', $id);

        return $request;
    }

    private function controller(
        DeleteTasaUseCase $useCase,
        bool $superUser,
        bool $validCsrf,
        string $expectedRoute
    ): array {
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('isTokenValid')->willReturn($validCsrf);

        $sessionData = AdminSessionData::empty();
        $sessionData->setSuperUser($superUser);
        $sessionService = $this->createMock(AdminSessionServiceInterface::class);
        $sessionService->method('getSessionData')->willReturn($sessionData);

        $controller = new TasaDeleteController(
            $useCase,
            new BackofficeActionGuard($csrf, $sessionService)
        );
        $session = new Session(new MockArraySessionStorage());
        $controller->setSession($session);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);

        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->expects(self::once())
            ->method('generate')
            ->with($expectedRoute, [], 0)
            ->willReturn('/' . $expectedRoute);
        $controller->setUrlGenerator($urlGenerator);

        return [$controller, $session];
    }
}
