<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Presupuesto\PresupuestoMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestos;

class OraclePresupuestoRepository implements PresupuestoRepositoryInterface
{
    
    /** @var PrextPresupuestos */
    private $table;

    public function __construct(PrextPresupuestos $table)
    {
        $this->table = $table;
    }

    public function findById(string $id): ?Presupuesto
    {
        return $this->map($this->table->findHeader($id), $id);
    }

    public function findByIdForUpdate(string $id): ?Presupuesto
    {
        return $this->map($this->table->findHeader($id), $id);
    }

    public function findDraftBySolicitudId(string $solicitudId): ?Presupuesto
    {
        $row = $this->table->findDraftHeader($solicitudId);
        return $row === null ? null : $this->map($row, $row->codnum);
    }

    public function findByLastVersion(string $solicitudId): ?Presupuesto
    {
        $row = $this->table->findLastVersionHeader($solicitudId);
        return $row === null ? null : $this->map($row, $row->codnum);
    }

    public function save(Presupuesto $presupuesto): void
    {
        if ($presupuesto->getId() === null) {
            $presupuesto->assignId($this->table->insertHeader($presupuesto));
            $this->table->insertLines($presupuesto);
        } else {
            $this->table->updateHeader($presupuesto);
            $this->table->replaceLines($presupuesto);
        }
    }

    public function nextNumber(string $anyoAcademico): string
    {
        return $this->table->nextNumber($anyoAcademico);
    }

    private function map(?object $row, string $id): ?Presupuesto
    {
        return PresupuestoMapper::map(
            $row,
            $row === null ? [] : $this->table->findLines($id)
        );
    }
}