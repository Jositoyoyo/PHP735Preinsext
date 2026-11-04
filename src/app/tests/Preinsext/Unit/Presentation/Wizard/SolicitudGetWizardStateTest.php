<?php

namespace Tests\Preinsext\Unit\Presentation\Wizard;

use PHPUnit\Framework\TestCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Presentation\Wizard\SolicitudGetWizardState;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Presentation\Wizard\SolicitudWizardState;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Unit/Presentation/Wizard/SolicitudGetWizardStateTest.php --do-not-cache-result
class SolicitudGetWizardStateTest extends TestCase
{
    public function testReturnsNullWhenNoDraftExists(): void
    {
        /** @var object */
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findOneBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678Z')
            ->willReturn(null);
        /** @var object */
        $wizardService = $this->createMock(SolicitudWizardService::class);
        $wizardService->expects(self::never())->method('resolve');

        $state = (new SolicitudGetWizardState($repository, $wizardService))
            ->getWizardState('NIF', '12345678Z', SolicitudWizardState::STEP_TIPO_CURSO);

        self::assertNull($state);
    }

    public function testResolvesStateForExistingDraftAndRequestedStep(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', 'REF001', '2026');
        /** @var object */
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findOneBorradorByTipoDocNumDoc')
            ->with('NIF', '12345678Z')
            ->willReturn($solicitud);
        /** @var object */
        $expectedState = new SolicitudWizardState($solicitud, SolicitudWizardState::STEP_CURSO, [], [], [], null, false);
        /** @var object */
        $wizardService = $this->createMock(SolicitudWizardService::class);
        $wizardService->expects(self::once())
            ->method('resolve')
            ->with($solicitud, SolicitudWizardState::STEP_CURSO)
            ->willReturn($expectedState);

        $state = (new SolicitudGetWizardState($repository, $wizardService))
            ->getWizardState('NIF', '12345678Z', SolicitudWizardState::STEP_CURSO);

        self::assertSame($expectedState, $state);
    }
}
