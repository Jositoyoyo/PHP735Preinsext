<?php

namespace Backoffice\Presentation\Abstractions\Session;

use Backoffice\Application\ReadModel\Administrador\AdministradorLoginResponseReadModel;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Presentation\Session\AdminSessionData;

interface AdminSessionServiceInterface
{
    public function getSessionData(): AdminSessionData;

    public function iniciarSesion(Administrador $admin): void;

    public function iniciarSesionDesdeLogin(AdministradorLoginResponseReadModel $login): void;

    public function iniciarCambioPasswordDesdeLogin(AdministradorLoginResponseReadModel $login): void;

    public function refreshAdminName(string $nombre): void;

    public function cerrarSesion(): void;

    public function clear(): void;

    public function getSelectedPeriodoCodnum(): ?string;

    public function setSelectedPeriodoCodnum(?string $codnum): void;

    public function getSelectedPeriodoAnyoAcademico(): ?string;

    public function setSelectedPeriodoAnyoAcademico(?string $anyoAcademico): void;
}
