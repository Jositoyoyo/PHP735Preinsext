<?php

namespace Preinsext\Presentation\Wizard;

use Preinsext\Domain\Entity\Solicitud;

class SolicitudWizardState
{
    
    const STEP_TIPO_CURSO       = 'tipo_curso';
    const STEP_CURSO            = 'curso';
    const STEP_ALOJAMIENTO      = 'alojamiento';
    const STEP_DATOS_PERSONALES = 'datos_personales';
    const STEP_DOCUMENTACION    = 'documentacion';
    const STEP_REGISTRAR        = 'registrar';

    /** @var Solicitud */
    private $solicitud;
    /** @var string|null */
    private $currentStep;
    /** @var array */
    private $completedSteps;
    /** @var array */
    private $accessibleSteps;
    /** @var array */
    private $stepRoutes;
    /** @var string|null */
    private $nextRoute;
    /** @var bool */
    private $canRegister;

    public function __construct(
        Solicitud $solicitud,
        ?string $currentStep,
        array $completedSteps,
        array $accessibleSteps,
        array $stepRoutes,
        ?string $nextRoute,
        bool $canRegister
    ) {
        $this->solicitud = $solicitud;
        $this->currentStep = $currentStep;
        $this->completedSteps = $completedSteps;
        $this->accessibleSteps = $accessibleSteps;
        $this->stepRoutes = $stepRoutes;
        $this->nextRoute = $nextRoute;
        $this->canRegister = $canRegister;
    }

    public function getSolicitud(): Solicitud
    {
        return $this->solicitud;
    }

    public function getCurrentStep(): ?string
    {
        return $this->currentStep;
    }

    public function getCompletedSteps(): array
    {
        return $this->completedSteps;
    }

    public function getAccessibleSteps(): array
    {
        return $this->accessibleSteps;
    }

    public function getStepRoutes(): array
    {
        return $this->stepRoutes;
    }

    public function getNextRoute(): ?string
    {
        return $this->nextRoute;
    }

    public function getNextRouteOrDefault(string $default = ''): ?string
    {
        return $this->nextRoute ?? $default;
    }

    public function getCanRegister(): bool
    {
        return $this->canRegister;
    }

    public function isCurrentStep(string $step): bool
    {
        return $this->currentStep === $step;
    }

    public function isStepCompleted(string $step): bool
    {
        return in_array($step ?? $this->currentStep, $this->completedSteps, true);
    }

    public function isStepAccessible(?string $step = null): bool
    {
        return in_array($step ?? $this->currentStep, $this->accessibleSteps, true);
    }

    public function getStepRoute(string $step): ?string
    {
        return $this->stepRoutes[$step] ?? null;
    }

    public function getStepState(string $step): string
    {
        if ($this->isCurrentStep($step)) {
            return 'current';
        }

        if ($this->isStepCompleted($step)) {
            return 'completed';
        }

        if ($this->isStepAccessible($step)) {
            return 'pending';
        }

        return 'upcoming';
    }
}
