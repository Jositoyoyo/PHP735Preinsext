<?php

namespace Preinsext\Presentation\TwigExtensions;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Presentation\Session\SessionData;
use Preinsext\Presentation\Session\PreinsextSessionService;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Preinsext\Domain\Entity\Solicitud;
use Base\Shared\Presentation\Version\GetVersion;

class PreinsextTwigExtension extends AbstractExtension
{
    
    /** @var RequestStack */
    private $requestStack;
    /** @var PreinsextSessionService */
    private $sessionService;
    /** @var SolicitudWizardService */
    private $wizardService;
    /** @var IPeriodoAcademicoAvailabilityService */
    private $periodoAcademicoAvailabilityService;
    /** @var GetVersion */
    private $getVersion;

    public function __construct(
        RequestStack $requestStack,
        SessionInterface $session,
        SolicitudWizardService $wizardService,
        IPeriodoAcademicoAvailabilityService $periodoAcademicoAvailabilityService
    )
    {
        $this->requestStack = $requestStack;
        $this->sessionService = new PreinsextSessionService($session);
        $this->wizardService = $wizardService;
        $this->periodoAcademicoAvailabilityService = $periodoAcademicoAvailabilityService;
        $this->getVersion = new GetVersion(__DIR__ . '/../../../../VERSION.json');
    }

    public function getFunctions()
    {
        return [
            new TwigFunction('solicitud', [$this, 'getSolicitud']),
            new TwigFunction('borrador', [$this, 'getSolicitud']),
            new TwigFunction('isAcceso', [$this, 'isAcceso']),
            new TwigFunction('isIndentificacion', [$this, 'isIndentificacion']),
            new TwigFunction('solCodnum', [$this, 'getSolCodnum']),
            new TwigFunction('tipoDoc', [$this, 'getTipoDoc']),
            new TwigFunction('numdoc', [$this, 'getNumdoc']),
            new TwigFunction('sessionData', [$this, 'getSessionData']),
            new TwigFunction('wizard_state', [$this, 'getWizardState']),
            new TwigFunction('course_type_route', [$this, 'getCourseTypeRoute']),
            new TwigFunction('canCreateNewSolicitudes', [$this, 'canCreateNewSolicitudes']),
            new TwigFunction('currentLang', [$this, 'getCurrentLang']),
            new TwigFunction('course_date_range', [$this, 'getCourseDateRange']),
            new TwigFunction('cardColumnClass', [$this, 'getCardColumnClass']),
            new TwigFunction('app_version', [$this, 'appVersion']),
            new TwigFunction('hostname', [$this, 'hostname']),
        ];
    }

    public function hostname(): string
    {
        $hostname = gethostname();
        return is_string($hostname) ? $hostname : 'unknown';
    }

    public function appVersion() : string
    {
        return $this->getVersion->get();
    }

    public function getSessionData(): SessionData
    {
        return $this->sessionService->getSessionData();
    }

    public function isAcceso(): bool
    {
        return $this->sessionService->isAcceso();
    }

    public function isIndentificacion(): bool
    {
        return $this->sessionService->isIndentificacion();
    }

    public function getSolCodnum(): ?string
    {
        return $this->sessionService->getSolCodnum();
    }

    public function getTipoDoc(): ?string
    {
        return $this->sessionService->getTipoDoc();
    }

    public function getNumdoc(): ?string
    {
        return $this->sessionService->getNumdoc();
    }

    public function getWizardState(?string $currentStep = null, Solicitud $solicitud): ?SolicitudWizardState
    {
        return $this->wizardService->resolve($solicitud, $currentStep);
    }

    public function canCreateNewSolicitudes(): bool
    {
        return $this->periodoAcademicoAvailabilityService->canCreateNewSolicitudes();
    }

    public function getCourseTypeRoute(?string $codnum): ?string
    {
        return $this->wizardService->getCourseRouteForType($codnum);
    }

    public function getCurrentLang(): string
    {
        if ($this->requestStack instanceof RequestStack) 
        {
            if ($request = $this->requestStack->getCurrentRequest()) 
            {
                return $request->getLocale();
            }
        }

        return 'en';
    }

    public function getCourseDateRange(?string $start, ?string $end): ?array
    {
        $inicio = $this->parseCourseDate($start);
        $fin = $this->parseCourseDate($end);
        if ($inicio === null || $fin === null || $inicio > $fin) {
            return null;
        }

        return [
            'format' => $inicio->format('Y') !== $fin->format('Y') ? 'different_years'
                : ($inicio->format('m') !== $fin->format('m') ? 'different_months' : 'same_month'),
            'start_day' => $inicio->format('j'),
            'start_month' => $inicio->format('m'),
            'start_year' => $inicio->format('Y'),
            'end_day' => $fin->format('j'),
            'end_month' => $fin->format('m'),
            'end_year' => $fin->format('Y'),
        ];
    }

    private function parseCourseDate(?string $value): ?\DateTimeImmutable
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        $value = trim($value);
        foreach (['Y-m-d', 'd/m/y', 'd/m/Y', 'd-m-y', 'd-m-Y', 'Y/m/d', 'Ymd'] as $format) {
            $date = \DateTimeImmutable::createFromFormat('!' . $format, $value);
            if ($date !== false && $date->format($format) === $value) {
                return $date;
            }
        }
        return null;
    }

    public function getCardColumnClass(int $total = 0): string
    {
        switch($total)
        {
            case 1:
                return 'col-md-12';
            case 2:
                return 'col-md-6';
            default:
                return 'col-md-4';
        }
    }

}
