<?php

namespace Backoffice\Application\Abstractions\Persistence\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;

interface PresupuestoDocumentRepositoryInterface
{
    public function save(string $presupuestoId, string $version, PresupuestoPdf $document, \DateTimeInterface $now): void;
    public function findByPresupuestoId(string $presupuestoId): ?PresupuestoPdf;
    public function delete(string $id): void;
}
