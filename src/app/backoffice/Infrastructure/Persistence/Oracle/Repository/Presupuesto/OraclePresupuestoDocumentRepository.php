<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoDocumentRepositoryInterface;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Backoffice\Infrastructure\Persistence\Mapper\Presupuesto\PresupuestoDocumentMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestoDocuments;

class OraclePresupuestoDocumentRepository implements PresupuestoDocumentRepositoryInterface
{

    /** @var PrextPresupuestoDocuments */
    private $table;

    public function __construct(PrextPresupuestoDocuments $table)
    {
        $this->table = $table;
    }

    public function findByPresupuestoId(string $presupuestoId): ?PresupuestoPdf
    {
        return PresupuestoDocumentMapper::mapRow(
            $this->table->findByBudget($presupuestoId)
        );
    }

    public function save(string $presupuestoId, string $version, PresupuestoPdf $document, \DateTimeInterface $now): void
    {
        $this->table->insert($presupuestoId, $version, $document, $now);
    }

    public function delete(string $id): void
    {
        $this->table->delete($id);
    }

}