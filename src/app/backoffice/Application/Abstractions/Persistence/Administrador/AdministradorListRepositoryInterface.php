<?php

namespace Backoffice\Application\Abstractions\Persistence\Administrador;

use Backoffice\Application\UseCase\Administrador\Listing\AdministradorListCriteria;
use Backoffice\Application\ReadModel\Administrador\AdministradorListItemReadModel;

interface AdministradorListRepositoryInterface
{
    /** @return AdministradorListItemReadModel[] */
    public function findAll(AdministradorListCriteria $criteria): array;
}
