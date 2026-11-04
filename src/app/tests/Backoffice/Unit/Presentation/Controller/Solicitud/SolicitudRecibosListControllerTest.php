<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\UseCase\Recibo\Listing\ReciboListUseCase;
use Backoffice\Domain\Entity\Recibo\ReciboMatricula;
use Backoffice\Presentation\Controller\Recibo\ReciboListController;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBag;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class SolicitudRecibosListControllerTest extends TestCase
{
    public function testRendersHtmlReceiptList(): void
    {
        $solicitud = $this->createMock(SolicitudDetailReadModel::class);
        $receipt = new ReciboMatricula('R1', new \DateTimeImmutable('2026-08-01'), '10', new \DateTimeImmutable('2026-08-02'), '10', null, true);
        $useCase = $this->createMock(ReciboListUseCase::class);
        $useCase->method('execute')->with('19')->willReturn(Result::ok([
            'solicitud' => $solicitud,
            'recibos' => [$receipt],
        ]));

        $controller = new ReciboListController($useCase);
        $twig = $this->createMock(Environment::class);
        $twig->expects(self::once())
            ->method('render')
            ->with('@backoffice/pages/recibo/list/index.html.twig', [
                'solicitud' => $solicitud,
                'recibos' => [$receipt],
            ])
            ->willReturn('<html>recibos</html>');
        $controller->setTwig($twig);

        $request = new Request();
        $request->attributes->set('solicitudId', '19');
        $response = $controller($request);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('<html>recibos</html>', $response->getContent());
    }

    public function testRedirectsToSolicitudOnControlledError(): void
    {
        $useCase = $this->createMock(ReciboListUseCase::class);
        $useCase->method('execute')->with('19')->willReturn(Result::invalid('app.solicitudes.recibos.messages.not_eligible'));
        $controller = new ReciboListController($useCase);
        $this->dependencies($controller);

        $request = new Request();
        $request->attributes->set('solicitudId', '19');
        $response = $controller($request);

        self::assertSame(302, $response->getStatusCode());
        self::assertSame('/solicitudes/19', $response->headers->get('Location'));
    }

    private function dependencies(ReciboListController $controller): void
    {
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $url = $this->createMock(UrlGeneratorInterface::class);
        $url->method('generate')->willReturn('/solicitudes/19');
        $session = new Session(new MockArraySessionStorage());
        $session->registerBag(new FlashBag());

        $controller->setTranslator($translator);
        $controller->setUrlGenerator($url);
        $controller->setSession($session);
    }
}
