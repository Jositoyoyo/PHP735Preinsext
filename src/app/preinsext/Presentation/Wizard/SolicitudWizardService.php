<?php

namespace Preinsext\Presentation\Wizard;

use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;

class SolicitudWizardService
{
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;

    public function __construct(TipoCursoRepositoryInterface $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }
    const ROUTE_TIPO_CURSO       = 'preinsext.solicitud.tipo-curso';
    const ROUTE_CURSO_CUCE       = 'preinsext.solicitud.curso-cuce';
    const ROUTE_CURSO_CEFE       = 'preinsext.solicitud.curso-cefe';
    const ROUTE_ALOJAMIENTO      = 'preinsext.solicitud.alojamiento';
    const ROUTE_DATOS_PERSONALES = 'preinsext.solicitud.datos-personales';
    const ROUTE_DOCUMENTACION    = 'preinsext.solicitud.documentacion';
    const ROUTE_REGISTRAR        = 'preinsext.solicitud.registrar';

    public function resolve(Solicitud $solicitud, ?string $currentStep = null): SolicitudWizardState
    {
        $courseRoute = $this->resolveCourseRoute($solicitud);

        $completedSteps = [];
        if ($solicitud->tipoCursoCompletado()) {
            $completedSteps[] = SolicitudWizardState::STEP_TIPO_CURSO;
        }
        if ($solicitud->cursoCompletado()) {
            $completedSteps[] = SolicitudWizardState::STEP_CURSO;
        }
        if ($solicitud->alojamientoCompletado()) {
            $completedSteps[] = SolicitudWizardState::STEP_ALOJAMIENTO;
        }
        if ($solicitud->datosPersonalesCompletado()) {
            $completedSteps[] = SolicitudWizardState::STEP_DATOS_PERSONALES;
        }
        if ($solicitud->documentacionCompletado()) {
            $completedSteps[] = SolicitudWizardState::STEP_DOCUMENTACION;
        }
        if ($solicitud->getIdEstado() === 'P') {
            $completedSteps[] = SolicitudWizardState::STEP_REGISTRAR;
        }

        $accessibleSteps = [SolicitudWizardState::STEP_TIPO_CURSO];
        if ($solicitud->tipoCursoCompletado() && $courseRoute) {
            $accessibleSteps[] = SolicitudWizardState::STEP_CURSO;
        }
        if ($solicitud->cursoCompletado()) {
            $accessibleSteps[] = SolicitudWizardState::STEP_ALOJAMIENTO;
        }
        if ($solicitud->alojamientoCompletado()) {
            $accessibleSteps[] = SolicitudWizardState::STEP_DATOS_PERSONALES;
        }
        if ($solicitud->datosPersonalesCompletado()) {
            $accessibleSteps[] = SolicitudWizardState::STEP_DOCUMENTACION;
        }
        if ($solicitud->documentacionCompletado() && $solicitud->getIdEstado() === 'B') 
        {
            $accessibleSteps[] = SolicitudWizardState::STEP_REGISTRAR;
        }

        $stepRoutes = [
            SolicitudWizardState::STEP_TIPO_CURSO => self::ROUTE_TIPO_CURSO,
            SolicitudWizardState::STEP_CURSO => $courseRoute,
            SolicitudWizardState::STEP_ALOJAMIENTO => self::ROUTE_ALOJAMIENTO,
            SolicitudWizardState::STEP_DATOS_PERSONALES => self::ROUTE_DATOS_PERSONALES,
            SolicitudWizardState::STEP_DOCUMENTACION => self::ROUTE_DOCUMENTACION,
            SolicitudWizardState::STEP_REGISTRAR => self::ROUTE_REGISTRAR,
        ];

        $canRegister = $solicitud->registroCompletado() && $solicitud->getIdEstado() === 'B';

        return new SolicitudWizardState(
            $solicitud,
            $currentStep,
            $completedSteps,
            $accessibleSteps,
            $stepRoutes,
            $this->resolveNextRoute($solicitud, $stepRoutes, $canRegister),
            $canRegister
        );
    }

    private function resolveNextRoute(Solicitud $solicitud, array $stepRoutes, bool $canRegister): ?string
    {
        if (!$solicitud->tipoCursoCompletado()) {
            return $stepRoutes[SolicitudWizardState::STEP_TIPO_CURSO];
        }

        if (!$solicitud->cursoCompletado()) {
            return $stepRoutes[SolicitudWizardState::STEP_CURSO] ?? self::ROUTE_TIPO_CURSO;
        }

        if (!$solicitud->alojamientoCompletado()) {
            return $stepRoutes[SolicitudWizardState::STEP_ALOJAMIENTO];
        }

        if (!$solicitud->datosPersonalesCompletado()) {
            return $stepRoutes[SolicitudWizardState::STEP_DATOS_PERSONALES];
        }

        if (!$solicitud->documentacionCompletado()) {
            return $stepRoutes[SolicitudWizardState::STEP_DOCUMENTACION];
        }

        if ($canRegister) {
            return $stepRoutes[SolicitudWizardState::STEP_REGISTRAR];
        }

        return null;
    }

    private function resolveCourseRoute(Solicitud $solicitud): ?string
    {
        return $this->getCourseRouteForType($solicitud->getTipoCodnum());
    }

    public function getCourseRouteForType(?string $codnum): ?string
    {
        if ($codnum === null || $codnum === '') {
            return null;
        }
        $tipo = $this->tiposCurso->findOneByCodNum($codnum);
        if ($tipo === null) {
            return null;
        }
        return trim((string) $tipo->getTipoCodalf()) === '51'
            ? self::ROUTE_CURSO_CUCE : self::ROUTE_CURSO_CEFE;
    }
}
