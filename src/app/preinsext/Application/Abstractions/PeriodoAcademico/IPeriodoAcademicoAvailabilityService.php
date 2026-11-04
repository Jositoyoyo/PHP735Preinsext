<?php

namespace Preinsext\Application\Abstractions\PeriodoAcademico;

interface IPeriodoAcademicoAvailabilityService
{
    public function canCreateNewSolicitudes(): bool;
}
