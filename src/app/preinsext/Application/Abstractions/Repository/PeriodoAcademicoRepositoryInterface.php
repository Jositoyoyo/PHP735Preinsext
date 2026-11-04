<?php

namespace Preinsext\Application\Abstractions\Repository;

use Preinsext\Application\ReadModel\PeriodoReadModel;

interface PeriodoAcademicoRepositoryInterface
{
    public function findLatest(): ?PeriodoReadModel;
}
