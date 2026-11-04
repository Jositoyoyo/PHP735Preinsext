<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Administrador;

use Backoffice\Application\ReadModel\Administrador\AdministradorDetailReadModel;
use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorDetailRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Administrador\AdministradorDetailMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextAdministradores;

class OracleAdministradorDetailRepository implements AdministradorDetailRepositoryInterface
{
    /** @var PrextAdministradores */
    private $administradores;

    public function __construct(PrextAdministradores $administradores)
    {
        $this->administradores = $administradores;
    }

    public function findById(string $id): ?AdministradorDetailReadModel
    {
        return AdministradorDetailMapper::mapRow($this->administradores->findById($id));
    }
}
