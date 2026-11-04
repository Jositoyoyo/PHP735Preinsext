<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto;

use Backoffice\Application\Abstractions\Persistence\Tasa\SelectablePresupuestoTasaRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Presupuesto\SelectablePresupuestoTasaMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasas;

class OracleSelectablePresupuestoTasaRepository implements
    SelectablePresupuestoTasaRepositoryInterface
{
    /** @var PrextTasas */
    private $tasas;

    public function __construct(PrextTasas $tasas)
    {
        $this->tasas = $tasas;
    }

    public function findByAcademicYear(string $anyoAcademico): array
    {
        return SelectablePresupuestoTasaMapper::mapRows(
            $this->tasas->findBudgetSelectableByAcademicYear($anyoAcademico)
        );
    }

    public function findByIds(array $ids): array
    {
        return SelectablePresupuestoTasaMapper::mapRows(
            $this->tasas->findAvailableForBudgetByIds($ids)
        );
    }
}
