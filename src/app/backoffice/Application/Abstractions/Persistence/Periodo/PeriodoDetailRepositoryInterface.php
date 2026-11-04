<?php

namespace Backoffice\Application\Abstractions\Persistence\Periodo;

use Backoffice\Application\ReadModel\Periodo\PeriodoDetailReadModel;

interface PeriodoDetailRepositoryInterface
{
    public function findById(string $codnum): ?PeriodoDetailReadModel;
}
