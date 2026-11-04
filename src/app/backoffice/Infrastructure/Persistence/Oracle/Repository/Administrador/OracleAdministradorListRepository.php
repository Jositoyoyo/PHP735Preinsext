<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Administrador;

use Backoffice\Application\UseCase\Administrador\Listing\AdministradorListCriteria;
use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorListRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Administrador\AdministradorListItemMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextAdministradores;

class OracleAdministradorListRepository implements AdministradorListRepositoryInterface
{
    /** @var PrextAdministradores */
    private $administradores;

    public function __construct(PrextAdministradores $administradores)
    {
        $this->administradores = $administradores;
    }

    public function findAll(AdministradorListCriteria $criteria): array
    {
        return AdministradorListItemMapper::mapRows($this->administradores->findAll());
    }
}
