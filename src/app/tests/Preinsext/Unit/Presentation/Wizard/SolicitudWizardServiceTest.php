<?php

namespace Tests\Preinsext\Unit\Presentation\Wizard;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Presentation\Wizard\SolicitudWizardState;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Presentation/Wizard/SolicitudWizardServiceTest.php --do-not-cache-result
class SolicitudWizardServiceTest extends TestCase
{
    public function testResolveStartsAtTipoCursoWhenSolicitudIsEmpty(): void
    {
        $state = ($this->wizard())->resolve(
            Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026'),
            SolicitudWizardState::STEP_TIPO_CURSO
        );

        self::assertSame(SolicitudWizardState::STEP_TIPO_CURSO, $state->getCurrentStep());
        self::assertSame(SolicitudWizardService::ROUTE_TIPO_CURSO, $state->getNextRoute());
        self::assertTrue($state->isCurrentStep(SolicitudWizardState::STEP_TIPO_CURSO));
        self::assertTrue($state->isStepAccessible(SolicitudWizardState::STEP_TIPO_CURSO));
        self::assertFalse($state->isStepAccessible(SolicitudWizardState::STEP_CURSO));
        self::assertFalse($state->getCanRegister());
    }

    public function testResolveUsesCuceRouteForTipoCursoOne(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setTipoCodnum('1');

        $state = ($this->wizard())->resolve($solicitud);

        self::assertSame(SolicitudWizardService::ROUTE_CURSO_CUCE, $state->getStepRoute(SolicitudWizardState::STEP_CURSO));
        self::assertSame(SolicitudWizardService::ROUTE_CURSO_CUCE, $state->getNextRoute());
        self::assertTrue($state->isStepCompleted(SolicitudWizardState::STEP_TIPO_CURSO));
        self::assertTrue($state->isStepAccessible(SolicitudWizardState::STEP_CURSO));
    }

    public function testResolveUsesCefeRouteForTipoCursoTwo(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setTipoCodnum('2');

        $state = ($this->wizard())->resolve($solicitud);

        self::assertSame(SolicitudWizardService::ROUTE_CURSO_CEFE, $state->getStepRoute(SolicitudWizardState::STEP_CURSO));
        self::assertSame(SolicitudWizardService::ROUTE_CURSO_CEFE, $state->getNextRoute());
    }

    public function testOtherCourseTypesUseCefeRoute(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'en');
        $solicitud->setTipoCodnum('3');
        self::assertSame(SolicitudWizardService::ROUTE_CURSO_CEFE, $this->wizard()->resolve($solicitud)->getNextRoute());
        $solicitud->setTipoCodnum('4');
        self::assertSame(SolicitudWizardService::ROUTE_CURSO_CUCE, $this->wizard()->resolve($solicitud)->getNextRoute());
    }

    public function testResolveProgressesToTheNextIncompleteStep(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setIdEstado('B');
        $wizard = $this->wizard();

        self::assertSame(SolicitudWizardService::ROUTE_TIPO_CURSO, $wizard->resolve($solicitud)->getNextRoute());

        $solicitud->setTipoCodnum('1');
        self::assertSame(SolicitudWizardService::ROUTE_CURSO_CUCE, $wizard->resolve($solicitud)->getNextRoute());

        $solicitud->setCursoCodnum('10');
        self::assertSame(SolicitudWizardService::ROUTE_ALOJAMIENTO, $wizard->resolve($solicitud)->getNextRoute());

        $solicitud->setAlojamiento(null, null, null, null, null, 'S');
        self::assertSame(SolicitudWizardService::ROUTE_DATOS_PERSONALES, $wizard->resolve($solicitud)->getNextRoute());

        $this->setCompletePersonalData($solicitud);
        self::assertSame(SolicitudWizardService::ROUTE_DOCUMENTACION, $wizard->resolve($solicitud)->getNextRoute());

        $solicitud->setMetodoPago('T');
        $state = $wizard->resolve($solicitud);
        self::assertSame(SolicitudWizardService::ROUTE_REGISTRAR, $state->getNextRoute());
        self::assertTrue($state->getCanRegister());
    }

    public function testResolveReturnsNoCourseRouteForUnknownTipoCurso(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setTipoCodnum('unknown');

        $state = ($this->wizard())->resolve($solicitud);

        self::assertNull($state->getStepRoute(SolicitudWizardState::STEP_CURSO));
        self::assertSame(SolicitudWizardService::ROUTE_TIPO_CURSO, $state->getNextRoute());
        self::assertFalse($state->isStepAccessible(SolicitudWizardState::STEP_CURSO));
    }

    public function testResolveAllowsRegistrationOnlyWhenSolicitudIsCompleteAndNotRegistered(): void
    {
        $state = ($this->wizard())->resolve($this->completeSolicitud('B'));

        self::assertTrue($state->getCanRegister());
        self::assertSame(SolicitudWizardService::ROUTE_REGISTRAR, $state->getNextRoute());
        self::assertTrue($state->isStepAccessible(SolicitudWizardState::STEP_REGISTRAR));
        self::assertSame('completed', $state->getStepState(SolicitudWizardState::STEP_DOCUMENTACION));
        self::assertNull($state->getStepRoute('unknown'));
        self::assertNull($state->getStepRoute('missing'));
        self::assertSame('upcoming', $state->getStepState('unknown'));
    }

    public function testResolveBlocksRegistrationWhenSolicitudIsAlreadyRegistered(): void
    {
        $state = ($this->wizard())->resolve($this->completeSolicitud('P'));

        self::assertFalse($state->getCanRegister());
        self::assertNull($state->getNextRoute());
        self::assertFalse($state->isStepAccessible(SolicitudWizardState::STEP_REGISTRAR));
        self::assertTrue($state->isStepCompleted(SolicitudWizardState::STEP_REGISTRAR));
    }

    private function completeSolicitud(string $estado): Solicitud
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $solicitud->setTipoCodnum('1');
        $solicitud->setCursoCodnum('10');
        $solicitud->setAlojamiento(null, null, null, null, null, 'S');
        $this->setCompletePersonalData($solicitud);
        $solicitud->setMetodoPago('T');
        $solicitud->setIdEstado($estado);

        return $solicitud;
    }

    private function setCompletePersonalData(Solicitud $solicitud): void
    {
        $solicitud->setDatosPersonales(
            'Ana', 'Lopez', 'D', '2000-01-01', 'ES', 'Estudiante', 'Calle Mayor',
            'ES', '28', '28001', '+34', '910000000', '+34', '600000000',
            'ana@example.test', 'B2', 'S', '2', 'web'
        );
    }

    private function wizard(): SolicitudWizardService
    {
        $types = $this->createMock(\Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->willReturnCallback(static function ($id) {
            if ($id === '1' || $id === '4') { return \Preinsext\Application\ReadModel\TipoCursoReadModel::create($id, 'CUCE', 'CUCE', null, 'S', '51'); }
            if ($id === '2' || $id === '3') { return \Preinsext\Application\ReadModel\TipoCursoReadModel::create($id, 'CEFE', 'Tipo', null, 'S', '48'); }
            return null;
        });
        return new SolicitudWizardService($types);
    }
}
