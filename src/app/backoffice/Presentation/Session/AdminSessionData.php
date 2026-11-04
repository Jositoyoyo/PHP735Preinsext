<?php

namespace Backoffice\Presentation\Session;

class AdminSessionData
{
    /** @var bool */
    private $authenticated = false;

    /** @var string|null */
    private $adminId;

    /** @var string|null */
    private $nombre;

    /** @var string|null */
    private $email;

    /** @var bool */
    private $isSuperUser = false;

    /** @var bool */
    private $passwordChangeRequired = false;

    /** @var string|null */
    private $selectedPeriodoCodnum;

    /** @var string|null */
    private $selectedPeriodoAnyoAcademico;

    private function __construct() {}

    public static function empty(): self
    {
        return new self();
    }

    public function isAuthenticated(): bool
    {
        return $this->authenticated;
    }

    public function setAuthenticated(bool $authenticated): void
    {
        $this->authenticated = $authenticated;
    }

    public function getAdminId(): ?string
    {
        return $this->adminId;
    }

    public function setAdminId(?string $adminId): void
    {
        $this->adminId = $adminId;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(?string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function isSuperUser(): bool
    {
        return $this->isSuperUser;
    }

    public function setSuperUser(bool $isSuperUser): void
    {
        $this->isSuperUser = $isSuperUser;
    }

    public function isPasswordChangeRequired(): bool
    {
        return $this->passwordChangeRequired;
    }

    public function setPasswordChangeRequired(bool $passwordChangeRequired): void
    {
        $this->passwordChangeRequired = $passwordChangeRequired;
    }

    public function getSelectedPeriodoCodnum(): ?string
    {
        return $this->selectedPeriodoCodnum;
    }

    public function setSelectedPeriodoCodnum(?string $selectedPeriodoCodnum): void
    {
        $this->selectedPeriodoCodnum = $selectedPeriodoCodnum;
    }

    public function getSelectedPeriodoAnyoAcademico(): ?string
    {
        return $this->selectedPeriodoAnyoAcademico;
    }

    public function setSelectedPeriodoAnyoAcademico(?string $selectedPeriodoAnyoAcademico): void
    {
        $this->selectedPeriodoAnyoAcademico = $selectedPeriodoAnyoAcademico;
    }
}
