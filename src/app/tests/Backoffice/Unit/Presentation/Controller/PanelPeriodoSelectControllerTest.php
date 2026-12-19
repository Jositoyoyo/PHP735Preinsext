<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Periodo\Select\PeriodoSelectUseCase;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Presentation\Controller\Panel\PanelPeriodoSelectController;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class PanelPeriodoSelectControllerTest extends TestCase
{
    public function testValidSelectionUpdatesSession(): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-31'), '2026-27', true);
        $useCase = $this->createMock(PeriodoSelectUseCase::class);
        $useCase->expects(self::once())->method('execute')->with('1')->willReturn(Result::ok($period));
        list($controller, $admin) = $this->controller($useCase);
        $response = $controller(Request::create('/panel/periodo-seleccionar', 'POST', ['panel_form' => ['periodo_codnum' => '1']]));
        self::assertTrue($response->isRedirect('/solicitudes'));
        self::assertSame('1', $admin->getSelectedPeriodoCodnum());
        self::assertSame('2026-27', $admin->getSelectedPeriodoAnyoAcademico());
    }

    public function testEmptySelectionReturnsToPanel(): void
    {
        $useCase = $this->createMock(PeriodoSelectUseCase::class);
        $useCase->expects(self::never())->method('execute');
        list($controller, $admin) = $this->controller($useCase);
        $response = $controller(Request::create('/panel/periodo-seleccionar', 'POST', ['panel_form' => ['periodo_codnum' => '']]));
        self::assertTrue($response->isRedirect('/panel'));
        self::assertNull($admin->getSelectedPeriodoCodnum());
    }

    private function controller(PeriodoSelectUseCase $useCase): array
    {
        $controller = new PanelPeriodoSelectController($useCase);
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $urls = $this->createMock(UrlGeneratorInterface::class);
        $urls->method('generate')->willReturnCallback(static function (string $route): string { return $route === 'backoffice/panel' ? '/panel' : '/solicitudes'; });
        $controller->setUrlGenerator($urls);
        return [$controller, $admin];
    }
}
