<?php

namespace Tests\Preinsext\Unit\Presentation\Wizard;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Wizard\SolicitudWizardState;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Presentation/Wizard/SolicitudWizardStateTest.php --do-not-cache-result
class SolicitudWizardStateTest extends TestCase
{
    public function testExposesValuesAndClassifiesWizardSteps(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        $state = new SolicitudWizardState(
            $solicitud,
            SolicitudWizardState::STEP_CURSO,
            [SolicitudWizardState::STEP_TIPO_CURSO],
            [SolicitudWizardState::STEP_TIPO_CURSO, SolicitudWizardState::STEP_CURSO, SolicitudWizardState::STEP_ALOJAMIENTO],
            [
                SolicitudWizardState::STEP_TIPO_CURSO => 'route_tipo',
                SolicitudWizardState::STEP_CURSO => 'route_curso',
            ],
            'route_next',
            true
        );

        self::assertSame($solicitud, $state->getSolicitud());
        self::assertSame(SolicitudWizardState::STEP_CURSO, $state->getCurrentStep());
        self::assertSame([SolicitudWizardState::STEP_TIPO_CURSO], $state->getCompletedSteps());
        self::assertSame(
            [SolicitudWizardState::STEP_TIPO_CURSO, SolicitudWizardState::STEP_CURSO, SolicitudWizardState::STEP_ALOJAMIENTO],
            $state->getAccessibleSteps()
        );
        self::assertSame('route_curso', $state->getStepRoute(SolicitudWizardState::STEP_CURSO));
        self::assertNull($state->getStepRoute(SolicitudWizardState::STEP_DOCUMENTACION));
        self::assertSame('route_next', $state->getNextRoute());
        self::assertSame('route_next', $state->getNextRouteOrDefault('fallback'));
        self::assertTrue($state->getCanRegister());

        self::assertTrue($state->isCurrentStep(SolicitudWizardState::STEP_CURSO));
        self::assertFalse($state->isCurrentStep(SolicitudWizardState::STEP_TIPO_CURSO));
        self::assertTrue($state->isStepCompleted(SolicitudWizardState::STEP_TIPO_CURSO));
        self::assertFalse($state->isStepCompleted(SolicitudWizardState::STEP_CURSO));
        self::assertTrue($state->isStepAccessible(SolicitudWizardState::STEP_ALOJAMIENTO));
        self::assertTrue($state->isStepAccessible());
        self::assertSame('current', $state->getStepState(SolicitudWizardState::STEP_CURSO));
        self::assertSame('completed', $state->getStepState(SolicitudWizardState::STEP_TIPO_CURSO));
        self::assertSame('pending', $state->getStepState(SolicitudWizardState::STEP_ALOJAMIENTO));
        self::assertSame('upcoming', $state->getStepState(SolicitudWizardState::STEP_DOCUMENTACION));
    }

    public function testUsesDefaultForMissingNextRouteAndNullCurrentStep(): void
    {
        $state = new SolicitudWizardState(
            Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026'),
            null,
            [],
            [],
            [],
            null,
            false
        );

        self::assertNull($state->getCurrentStep());
        self::assertNull($state->getNextRoute());
        self::assertSame('', $state->getNextRouteOrDefault());
        self::assertSame('fallback', $state->getNextRouteOrDefault('fallback'));
        self::assertFalse($state->isCurrentStep(SolicitudWizardState::STEP_TIPO_CURSO));
        self::assertFalse($state->isStepAccessible());
        self::assertFalse($state->getCanRegister());
    }
}
