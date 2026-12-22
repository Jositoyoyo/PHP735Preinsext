<?php

namespace Preinsext\Application\Abstractions\PeriodoAcademico;

use Preinsext\Application\ReadModel\PeriodoReadModel;

interface IPeriodoAcademicoAvailabilityService
{
    public function canCreateNewSolicitudes(): bool;

    public function findAvailablePeriod(): ?PeriodoReadModel;
}
