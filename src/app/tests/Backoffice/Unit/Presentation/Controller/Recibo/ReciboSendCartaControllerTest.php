<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Recibo;

use Backoffice\Application\UseCase\Recibo\Carta\SendCartaConfirmacionMatriculaUseCase;
use Backoffice\Presentation\Controller\Recibo\ReciboSendCartaController;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ReciboSendCartaControllerTest extends TestCase
{
    public function testValidRequestSendsLetterAndRedirectsToReceiptList(): void
    {
        $useCase = $this->createMock(SendCartaConfirmacionMatriculaUseCase::class);
        $useCase->expects(self::once())->method('execute')->with(' 19 ', 'Nota')
            ->willReturn(Result::ok(null, 'app.solicitudes.recibos.messages.letter_sent'));
        list($controller, $session) = $this->controller($useCase, true);

        $response = $controller($this->request());

        self::assertTrue($response->isRedirect('/recibos/19'));
        self::assertSame(['app.solicitudes.recibos.messages.letter_sent'], $session->getFlashBag()->peek('success'));
    }

    public function testInvalidCsrfDoesNotSendLetter(): void
    {
        $useCase = $this->createMock(SendCartaConfirmacionMatriculaUseCase::class);
        $useCase->expects(self::never())->method('execute');
        list($controller, $session) = $this->controller($useCase, false);

        $response = $controller($this->request());

        self::assertTrue($response->isRedirect('/recibos/19'));
        self::assertSame(['app.solicitudes.recibos.messages.csrf_invalid'], $session->getFlashBag()->peek('danger'));
    }

    private function request(): Request
    {
        $request = Request::create('/solicitudes/19/recibos/carta/enviar', 'POST', [
            '_token' => 'token',
            'nota' => 'Nota',
        ]);
        $request->attributes->set('solicitudId', ' 19 ');

        return $request;
    }

    private function controller(SendCartaConfirmacionMatriculaUseCase $useCase, bool $validCsrf): array
    {
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('isTokenValid')->willReturn($validCsrf);
        $controller = new ReciboSendCartaController($useCase);
        $controller->setCsrfTokenManager($csrf);
        $session = new Session(new MockArraySessionStorage());
        $controller->setSession($session);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->with(
            'backoffice/solicitudes/recibos',
            ['solicitudId' => ' 19 '],
            0
        )->willReturn('/recibos/19');
        $controller->setUrlGenerator($urlGenerator);

        return [$controller, $session];
    }
}
