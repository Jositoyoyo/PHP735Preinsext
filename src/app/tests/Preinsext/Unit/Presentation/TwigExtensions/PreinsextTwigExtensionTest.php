<?php

namespace Tests\Preinsext\Unit\Presentation\TwigExtensions;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\TwigExtensions\PreinsextTwigExtension;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Preinsext\Domain\Entity\Persona;
use Preinsext\Presentation\Session\SessionData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class PreinsextTwigExtensionTest extends TestCase
{
    public function testRegistersSolicitudAndLegacyBorradorFunctions(): void
    {
        $extension = $this->createExtension(
            $this->createMock(SolicitudWizardService::class)
        );
        $functionNames = array_map(function ($function): string {
            return $function->getName();
        }, $extension->getFunctions());

        self::assertContains('solicitud', $functionNames);
        self::assertContains('borrador', $functionNames);
    }

    public function testWizardStateUsesProvidedSolicitud(): void
    {
        $solicitud = $this->createMock(Solicitud::class);
        $state = $this->createMock(SolicitudWizardState::class);
        $wizardService = $this->createMock(SolicitudWizardService::class);
        $wizardService->expects(self::once())
            ->method('resolve')
            ->with($solicitud, SolicitudWizardState::STEP_TIPO_CURSO)
            ->willReturn($state);

        $extension = $this->createExtension($wizardService);

        self::assertSame(
            $state,
            $extension->getWizardState(SolicitudWizardState::STEP_TIPO_CURSO, $solicitud)
        );
    }

    public function testExposesSessionAndPeriodAvailabilityData(): void
    {
        $session = new Session(new MockArraySessionStorage());
        $data = SessionData::fromPersonaAndAnyaca(Persona::create(
            'NIF', '12345678Z', 'Ana', 'Lopez', 'Garcia', 'M', '2000-01-01',
            'ES', 'ES', 'Calle Mayor', '1', '28001', 'Madrid', 'ana@example.test',
            '910000000', '600000000'
        ), '2026');
        $data->setAcceso(true);
        $data->setIndentificacion(true);
        $data->setSolCodnum('SOL1');
        $session->set('preinsext', $data);
        $periodos = $this->createMock(IPeriodoAcademicoAvailabilityService::class);
        $periodos->expects(self::once())->method('canCreateNewSolicitudes')->willReturn(true);
        $extension = new PreinsextTwigExtension(new RequestStack(), $session, $this->createMock(SolicitudWizardService::class), $periodos);

        self::assertSame($data, $extension->getSessionData());
        self::assertTrue($extension->isAcceso());
        self::assertTrue($extension->isIndentificacion());
        self::assertSame('SOL1', $extension->getSolCodnum());
        self::assertSame('NIF', $extension->getTipoDoc());
        self::assertSame('12345678Z', $extension->getNumdoc());
        self::assertTrue($extension->canCreateNewSolicitudes());
    }

    public function testLanguageCardColumnsHostnameAndVersionHaveDefaults(): void
    {
        $extension = $this->createExtension($this->createMock(SolicitudWizardService::class));

        self::assertSame('en', $extension->getCurrentLang());
        self::assertSame('col-md-12', $extension->getCardColumnClass(1));
        self::assertSame('col-md-6', $extension->getCardColumnClass(2));
        self::assertSame('col-md-4', $extension->getCardColumnClass(0));
        self::assertNotSame('', $extension->hostname());
        self::assertNotSame('', $extension->appVersion());
    }

    public function testLanguageUsesCurrentRequestLocale(): void
    {
        $request = Request::create('/');
        $request->setLocale('fr');
        $requestStack = new RequestStack();
        $requestStack->push($request);
        $extension = new PreinsextTwigExtension(
            $requestStack,
            $this->createMock(SessionInterface::class),
            $this->createMock(SolicitudWizardService::class),
            $this->createMock(IPeriodoAcademicoAvailabilityService::class)
        );

        self::assertSame('fr', $extension->getCurrentLang());
    }

    private function createExtension(
        SolicitudWizardService $wizardService
    ): PreinsextTwigExtension {
        $session = $this->createMock(SessionInterface::class);

        return new PreinsextTwigExtension(
            new RequestStack(),
            $session,
            $wizardService,
            $this->createMock(IPeriodoAcademicoAvailabilityService::class)
        );
    }
}
