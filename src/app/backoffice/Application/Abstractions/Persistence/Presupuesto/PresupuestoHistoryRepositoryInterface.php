<?php

namespace Backoffice\Application\Abstractions\Persistence\Presupuesto;

interface PresupuestoHistoryRepositoryInterface
{
    public function findBySolicitudId(string $solicitudId): array;
}
