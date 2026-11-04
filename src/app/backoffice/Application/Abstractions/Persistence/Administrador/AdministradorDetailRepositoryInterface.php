<?php

namespace Backoffice\Application\Abstractions\Persistence\Administrador;

use Backoffice\Application\ReadModel\Administrador\AdministradorDetailReadModel;

interface AdministradorDetailRepositoryInterface
{
    public function findById(string $id): ?AdministradorDetailReadModel;
}
