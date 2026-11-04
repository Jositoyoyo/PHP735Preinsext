<?php

namespace Backoffice\Domain\Repository\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;

interface PresupuestoRepositoryInterface
{
    public function findById(string $id): ?Presupuesto;
    public function findByIdForUpdate(string $id): ?Presupuesto;
    public function findDraftBySolicitudId(string $solicitudId): ?Presupuesto;
    public function findByLastVersion(string $solicitudId): ?Presupuesto;
    public function save(Presupuesto $presupuesto): void;
    public function nextNumber(string $anyoAcademico): string;
}
