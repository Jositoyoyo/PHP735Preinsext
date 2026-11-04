<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Administrador;

use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Administrador\AdministradorMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextAdministradores;

class OracleAdministradorRepository implements AdministradorRepositoryInterface
{
    /** @var PrextAdministradores */
    private $administradores;

    public function __construct(PrextAdministradores $administradores)
    {
        $this->administradores = $administradores;
    }

    public function findByEmail(string $email): ?Administrador
    {
        return AdministradorMapper::mapRowToEntity($this->administradores->findByEmail($email));
    }

    public function findById(string $id): ?Administrador
    {
        return AdministradorMapper::mapRowToEntity($this->administradores->findById($id));
    }


    public function save(Administrador $administrador): void
    {
        $this->administradores->create(
            $administrador->getNombre(),
            $administrador->getEmail(),
            $administrador->getPasswordHash(),
            $administrador->isSuperUser(),
            $administrador->isActive()
        );
    }

    public function update(Administrador $administrador): void
    {
        $this->administradores->update(
            $administrador->getId(),
            $administrador->getNombre(),
            $administrador->getEmail(),
            $administrador->getPasswordHash(),
            $administrador->isSuperUser(),
            $administrador->isActive(),
            $administrador->getTemporaryPasswordHash(),
            $administrador->getTemporaryPasswordExpiresAt(),
            $administrador->mustChangePassword(),
            $administrador->getPasswordUpdatedAt()
        );
    }

    public function delete(Administrador $administrador): void
    {
        $this->administradores->deleteById($administrador->getId());
    }
}
