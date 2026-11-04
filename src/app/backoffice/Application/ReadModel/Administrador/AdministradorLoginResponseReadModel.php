<?php

namespace Backoffice\Application\ReadModel\Administrador;

use Backoffice\Domain\Entity\Administrador\Administrador;

class AdministradorLoginResponseReadModel
{
    /** @var string */
    private $adminId;

    /** @var string */
    private $nombre;

    /** @var string */
    private $email;

    /** @var bool */
    private $superUser;

    /** @var bool */
    private $requiresPasswordChange;

    private function __construct(string $adminId, string $nombre, string $email, bool $superUser, bool $requiresPasswordChange)
    {
        $this->adminId = $adminId;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->superUser = $superUser;
        $this->requiresPasswordChange = $requiresPasswordChange;
    }

    public static function fromAdministrador(Administrador $admin, bool $requiresPasswordChange = false): self
    {
        return new self(
            $admin->getId(),
            $admin->getNombre(),
            $admin->getEmail(),
            $admin->isSuperUser(),
            $requiresPasswordChange
        );
    }

    public function getAdminId(): string
    {
        return $this->adminId;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function isSuperUser(): bool
    {
        return $this->superUser;
    }

    public function requiresPasswordChange(): bool
    {
        return $this->requiresPasswordChange;
    }
}
