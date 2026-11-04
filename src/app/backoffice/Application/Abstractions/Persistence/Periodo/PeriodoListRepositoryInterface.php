<?php

namespace Backoffice\Application\Abstractions\Persistence\Periodo;

use Backoffice\Application\UseCase\Periodo\Listing\PeriodoListCriteria;
use Backoffice\Application\ReadModel\Periodo\PeriodoListItemReadModel;

interface PeriodoListRepositoryInterface
{
    /** @return PeriodoListItemReadModel[] */
    public function findAll(PeriodoListCriteria $criteria): array;
}
