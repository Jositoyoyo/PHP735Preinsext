<?php

namespace Tests\Preinsext\Unit\Presentation\Controller;

use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Application\ReadModel\PeriodoReadModel;
use Preinsext\Application\UseCase\Acceso\AccesoUseCase;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaCommand;
use Preinsext\Domain\Entity\Persona;
use Preinsext\Presentation\Controller\Acceso\AccesoController;
use Preinsext\Presentation\Controller\Solicitud\SolicitudNuevaController;
use Preinsext\Presentation\Form\Acceso\AccesoFormType;
use Preinsext\Presentation\Session\PreinsextSessionService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class AccesoPeriodoControllerTest extends TestCase
{
    /** @dataProvider accessScenarios */
    public function testAccessStoresOptionalPeriodAndKeepsRedirects(bool $hasReference, bool $hasPeriod): void
    {
        $persona = $hasReference
            ? Persona::createFromSolicitud('NIF', '12345678Z', 'Ana', 'Lopez', '2000-01-01', 'ES', 'ES', 'Calle', 'ana@example.test', '910000000', '600000000', 'REF1')
            : Persona::nueva('NIF', '12345678Z');
        $handler = $this->createMock(AccesoUseCase::class);
        $handler->method('handle')->willReturn(Result::ok(['persona' => $persona, 'periodo' => $hasPeriod ? $this->period() : null]));
        $controller = new AccesoController($handler, $this->createMock(AccesoFormType::class));
        $session = $this->session();
        $controller->setSession($session);
        $controller->setUrlGenerator($this->generator());

        $response = $controller(Request::create('/', 'POST', ['form' => []]));

        self::assertTrue($response->isRedirect($hasReference ? '/referencia' : '/home'));
        $sessionService = new PreinsextSessionService($session);
        self::assertTrue($sessionService->isAcceso());
        self::assertSame($hasPeriod ? '2027/28' : null, $sessionService->getAnyanyaca());
    }

    public function accessScenarios(): array
    {
        return [[false, false], [true, false], [false, true], [true, true]];
    }

    public function testNewSolicitudUsesPeriodOpenedAfterLogin(): void
    {
        $handler = $this->createMock(SolicitudNuevaActionUseCase::class);
        $handler->expects(self::once())->method('handle')->with(self::callback(static function (SolicitudNuevaCommand $command): bool {
            return $command->getAnyAnyaca() === '2027/28';
        }))->willReturn(Result::ok('123'));
        $periodos = $this->createMock(IPeriodoAcademicoAvailabilityService::class);
        $periodos->method('findAvailablePeriod')->willReturn($this->period());
        $controller = new SolicitudNuevaController($handler, $periodos);
        $session = $this->session();
        (new PreinsextSessionService($session))->iniciarSesion(Persona::nueva('NIF', '12345678Z'), null);
        $controller->setSession($session);
        $controller->setUrlGenerator($this->generator());

        self::assertTrue($controller()->isRedirect('/tipo-curso'));
        self::assertSame('123', (new PreinsextSessionService($session))->getSolCodnum());
    }

    public function testNewSolicitudIsRejectedWhenPeriodIsUnavailable(): void
    {
        $handler = $this->createMock(SolicitudNuevaActionUseCase::class);
        $handler->expects(self::never())->method('handle');
        $periodos = $this->createMock(IPeriodoAcademicoAvailabilityService::class);
        $periodos->method('findAvailablePeriod')->willReturn(null);
        $controller = new SolicitudNuevaController($handler, $periodos);
        $session = $this->session();
        $controller->setSession($session);
        $controller->setUrlGenerator($this->generator());
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);

        self::assertTrue($controller()->isRedirect('/home'));
        self::assertSame(['common.warning.wizard_closed_no_open_periods'], $session->getFlashBag()->get('warning'));
    }

    private function period(): PeriodoReadModel
    {
        return new PeriodoReadModel('1', 'Periodo', new \DateTimeImmutable('today'), new \DateTimeImmutable('+1 year'), '2027/28', 'S');
    }

    private function session(): Session
    {
        return new Session(new MockArraySessionStorage());
    }

    private function generator(): UrlGeneratorInterface
    {
        $generator = $this->createMock(UrlGeneratorInterface::class);
        $generator->method('generate')->willReturnCallback(static function (string $route): string {
            return [
                'preinsext.home' => '/home',
                'preinsext.referencia' => '/referencia',
                'preinsext.solicitud.tipo-curso' => '/tipo-curso',
            ][$route];
        });
        return $generator;
    }
}
