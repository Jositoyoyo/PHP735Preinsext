<?php

namespace Backoffice\Presentation\TwigExtensions;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Backoffice\Presentation\Session\AdminSessionData;
use Backoffice\Presentation\Session\BackofficeSessionService;
use Base\Shared\Presentation\Version\GetVersion;

class BackofficeTwigExtension extends AbstractExtension
{

    /** @var BackofficeSessionService */
    private $sessionService;
    /** @var RequestStack */
    private $requestStack;
    /** @var GetVersion */
    private $getVersion;

    public function __construct(SessionInterface $session, RequestStack $requestStack)
    {
        $this->sessionService = new BackofficeSessionService($session);
        $this->requestStack   = $requestStack;
        $this->getVersion     = new GetVersion(__DIR__ . '/../../../../VERSION.json');
    }

    public function getFunctions()
    {
        return [
            new TwigFunction('sessionData', [$this, 'getSessionData']),
            new TwigFunction('isAuthenticated', [$this, 'isAuthenticated']),
            new TwigFunction('isSuperUser', [$this, 'isSuperUser']),
            new TwigFunction('selectedPeriodoCodnum', [$this, 'selectedPeriodoCodnum']),
            new TwigFunction('nombre', [$this, 'getNombre']),
            new TwigFunction('anyoAcademico', [$this, 'getAnyoAcademico']),
            new TwigFunction('publicAppURL', [$this, 'publicAppURL']),
            new TwigFunction('estadoBadgeClass', [$this, 'estadoBadgeClass']),
            new TwigFunction('showBreadcrumb', [$this, 'showBreadcrumb']),
            new TwigFunction('app_version', [$this, 'appVersion']),
            new TwigFunction('app_version_details', [$this, 'appVersionDetails']),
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

    /** @return array<string, mixed> */
    public function appVersionDetails(): array
    {
        return $this->getVersion->getMetadata();
    }

    public function getSessionData(): AdminSessionData
    {
        return $this->sessionService->getSessionData();
    }

    public function isAuthenticated(): bool
    {
        return $this->sessionService->getSessionData()->isAuthenticated();
    }

    public function isSuperUser() : bool
    {
        return $this->sessionService->getSessionData()->isSuperUser();
    }

    public function selectedPeriodoCodnum() : ?string
    {
        $codnum = $this->sessionService->getSessionData()->getSelectedPeriodoCodnum();

        return $codnum !== null ? (string) $codnum : null;
    }

    public function getNombre(): ?string
    {
        return $this->sessionService->getSessionData()->getNombre();
    }

    public function getAnyoAcademico(): ?string
    {
        return $this->sessionService->getSessionData()->getSelectedPeriodoAnyoAcademico();
    }

    public function publicAppURL() : string
    {
        return $_ENV['APP_PUBLIC_URL'] ?? '';
    }

    public function showBreadcrumb(): bool
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null) {
            return false;
        }

        $route = (string) $request->attributes->get('_route', '');
        if ($route === '') {
            return false;
        }

        return !in_array($route, [
            'index',
            'backoffice/recuperar-credenciales',
            'backoffice/salir',
            'backoffice/panel',
        ], true);
    }

    public function estadoBadgeClass(?string $estado): string
    {
        $estado = $estado !== null ? strtoupper(trim($estado)) : null;

        if ($estado === null || $estado === '') {
            return 'bg-light text-dark border';
        }

        $classes = [
            'A' => 'bg-success',
            'P' => 'bg-warning',
            'D' => 'bg-danger'
        ];

        return array_key_exists($estado, $classes) ? $classes[$estado] : 'bg-warning';
    }

}
