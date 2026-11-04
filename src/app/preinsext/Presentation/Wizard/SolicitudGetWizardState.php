<?php

namespace Preinsext\Presentation\Wizard;

use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudGetWizardState
{
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;
    /** @var SolicitudWizardService */
    private $wizardService;

    public function __construct(SolicitudRepositoryInterface $solicitudRepository, SolicitudWizardService $wizardService) 
    {
        $this->solicitudRepository = $solicitudRepository;
        $this->wizardService = $wizardService;
    }

    public function getWizardState(string $tipoDoc, string $numdoc, ?string $currentStep = null): ?SolicitudWizardState
    {
        if(!$solicitud = $this->solicitudRepository->findOneBorradorByTipoDocNumDoc($tipoDoc, $numdoc))
        {
            return null;
        }
        return $this->wizardService->resolve($solicitud, $currentStep);
    }
}
