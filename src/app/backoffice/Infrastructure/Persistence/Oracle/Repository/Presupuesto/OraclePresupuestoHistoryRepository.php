<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoHistoryRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestos;

class OraclePresupuestoHistoryRepository implements PresupuestoHistoryRepositoryInterface
{
    
    /** @var PrextPresupuestos */
    private $table;

    public function __construct(PrextPresupuestos $table)
    {
        $this->table = $table;
    }

    public function findBySolicitudId(string $solicitudId): array
    {
        return $this->table->findHistory($solicitudId);
    }
}
