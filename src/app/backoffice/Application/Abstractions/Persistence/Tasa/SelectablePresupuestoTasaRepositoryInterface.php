<?php

namespace Backoffice\Application\Abstractions\Persistence\Tasa;

use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;

interface SelectablePresupuestoTasaRepositoryInterface
{
    /** @return SelectablePresupuestoTasaReadModel[] */
    public function findByAcademicYear(string $anyoAcademico): array;

    /** @return SelectablePresupuestoTasaReadModel[] */
    public function findByIds(array $ids): array;
}
