<?php

namespace Backoffice\Presentation\Session;

use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Backoffice\Application\ReadModel\Administrador\AdministradorLoginResponseReadModel;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Presentation\Session\AdminSessionData;
use Backoffice\Presentation\Abstractions\Session\AdminSessionServiceInterface;

class BackofficeSessionService implements AdminSessionServiceInterface
{
    /** @var SessionInterface */
    private $session;

    /** @var string */
    private $sessionName = 'backoffice_session';

    public function __construct(SessionInterface $session)
    {
        $this->session = $session;
    }

    /**
     * @return AdminSessionData
     */
    public function getSessionData(): AdminSessionData
    {
        $data = $this->session->get($this->sessionName);

        if (!$data instanceof AdminSessionData) 
        {
            $data = AdminSessionData::empty();
            $this->updateSessionData($data);
        }

        return $data;
    }

    /**
     * Start admin session after successful authentication.
     *
     * @param Administrador $admin
     */
    public function iniciarSesion(Administrador $admin): void
    {
        $this->startAdminSession(
            $admin->getId(),
            $admin->getNombre(),
            $admin->getEmail(),
            $admin->isSuperUser()
        );
    }

    public function iniciarSesionDesdeLogin(AdministradorLoginResponseReadModel $login): void
    {
        $this->startAdminSession(
            $login->getAdminId(),
            $login->getNombre(),
            $login->getEmail(),
            $login->isSuperUser()
        );
    }

    public function iniciarCambioPasswordDesdeLogin(AdministradorLoginResponseReadModel $login): void
    {
        $sessionData = AdminSessionData::empty();
        $sessionData->setAuthenticated(false);
        $sessionData->setAdminId($login->getAdminId());
        $sessionData->setNombre($login->getNombre());
        $sessionData->setEmail($login->getEmail());
        $sessionData->setSuperUser(false);
        $sessionData->setPasswordChangeRequired(true);

        $this->updateSessionData($sessionData);
    }

    public function refreshAdminName(string $nombre): void
    {
        $data = $this->getSessionData();
        $data->setNombre($nombre);
        $this->updateSessionData($data);
    }

    public function cerrarSesion(): void
    {
        $this->clear();
    }

    public function clear(): void
    {
        $this->session->remove($this->sessionName);
    }

    public function getSelectedPeriodoCodnum(): ?string
    {
        return $this->getSessionData()->getSelectedPeriodoCodnum();
    }

    public function setSelectedPeriodoCodnum(?string $codnum): void
    {
        $data = $this->getSessionData();
        $data->setSelectedPeriodoCodnum($codnum);
        $this->updateSessionData($data);
    }

    public function getSelectedPeriodoAnyoAcademico(): ?string
    {
        return $this->getSessionData()->getSelectedPeriodoAnyoAcademico();
    }

    public function setSelectedPeriodoAnyoAcademico(?string $anyoAcademico): void
    {
        $data = $this->getSessionData();
        $data->setSelectedPeriodoAnyoAcademico($anyoAcademico);
        $this->updateSessionData($data);
    }

    private function updateSessionData(AdminSessionData $data): void
    {
        $this->session->set($this->sessionName, $data);
    }

    private function startAdminSession(string $adminId, string $nombre, string $email, bool $isSuperUser): void
    {
        $sessionData = AdminSessionData::empty();
        $sessionData->setAuthenticated(true);
        $sessionData->setAdminId($adminId);
        $sessionData->setNombre($nombre);
        $sessionData->setEmail($email);
        $sessionData->setSuperUser($isSuperUser);
        $sessionData->setPasswordChangeRequired(false);
        $this->updateSessionData($sessionData);
    }
}
