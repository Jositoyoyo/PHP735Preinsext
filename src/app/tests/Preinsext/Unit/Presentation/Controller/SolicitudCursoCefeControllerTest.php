<?php

namespace Tests\Preinsext\Unit\Presentation\Controller;

use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeActionUseCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Controller\Solicitud\SolicitudCursoCefeController;
use Preinsext\Presentation\Session\SessionData;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SolicitudCursoCefeControllerTest extends TestCase
{
    public function testGetShowsCourseSelectionWithoutRedirect(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026-27', 'es');
        $solicitud->setTipoCodnum('2');
        $view = $this->createMock(SolicitudViewService::class);
        $view->method('getSolicitud')->with('S1')->willReturn($solicitud);
        $view->expects(self::once())->method('getCursosCefe')->with($solicitud)->willReturn([]);
        $handler = $this->createMock(SolicitudCursoCefeActionUseCase::class);
        $handler->expects(self::never())->method('handle');
        $controller = $this->controller($view, $handler);

        self::assertSame(200, $controller(Request::create('/solicitud/curso-cefe'))->getStatusCode());
        self::assertSame([], $controller->renderData['cursos']);
    }

    public function testValidSelectionAdvancesToAccommodation(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026-27', 'es');
        $solicitud->setTipoCodnum('2');
        $view = $this->createMock(SolicitudViewService::class);
        $view->method('getSolicitud')->willReturn($solicitud);
        $handler = $this->createMock(SolicitudCursoCefeActionUseCase::class);
        $handler->method('handle')->willReturnCallback(static function ($command) use ($solicitud) {
            self::assertSame('C1', $command->getCursoCodnum());
            $solicitud->setCursoCodnum('C1');
            return Result::ok($solicitud);
        });
        $controller = $this->controller($view, $handler);
        $response = $controller(Request::create('/solicitud/curso-cefe', 'POST', ['curso_codnum' => 'C1']));
        self::assertTrue($response->isRedirect('/alojamiento'));
    }

    public function testInvalidSelectionRendersErrorInsteadOfRedirecting(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026-27', 'es');
        $solicitud->setTipoCodnum('2');
        $view = $this->createMock(SolicitudViewService::class);
        $view->method('getSolicitud')->willReturn($solicitud);
        $view->method('getCursosCefe')->willReturn([]);
        $handler = $this->createMock(SolicitudCursoCefeActionUseCase::class);
        $handler->method('handle')->willReturn(Result::badRequest('common.curso_not_found'));
        $controller = $this->controller($view, $handler);
        $response = $controller(Request::create('/solicitud/curso-cefe', 'POST', ['curso_codnum' => 'invalid']));
        self::assertSame(200, $response->getStatusCode());
        self::assertSame(['common.curso_not_found'], $controller->renderData['errores']);
    }

    private function controller(SolicitudViewService $view, SolicitudCursoCefeActionUseCase $handler): SolicitudCursoCefeController
    {
        $controller = new class($view, $handler) extends SolicitudCursoCefeController {
            /** @var array|null */
            public $renderData;
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $data = SessionData::emtpy();
        $data->setSolCodnum('S1');
        $session = new Session(new MockArraySessionStorage());
        $session->set('preinsext', $data);
        $generator = $this->createMock(UrlGeneratorInterface::class);
        $generator->method('generate')->willReturn('/alojamiento');
        $controller->setSession($session);
        $controller->setWizardService($this->wizard());
        $controller->setUrlGenerator($generator);
        return $controller;
    }

    private function wizard(): SolicitudWizardService
    {
        $types = $this->createMock(\Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->willReturnCallback(static function ($id) {
            if ($id === '1') { return \Preinsext\Application\ReadModel\TipoCursoReadModel::create('1', 'CUCE', null, 'S', '51', '2026'); }
            if ($id === '2' || $id === '3') { return \Preinsext\Application\ReadModel\TipoCursoReadModel::create($id, 'Tipo', null, 'S', '48', '2026'); }
            return null;
        });
        return new SolicitudWizardService($types);
    }
}
