<?php

namespace Tests\Backoffice\Unit\Application\Support\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;

class InMemoryBudgetRepository implements PresupuestoRepositoryInterface
{
    /** @var Presupuesto|null */
    private $budget;
    /** @var \Throwable|null */
    private $saveException;
    /** @var int */
    public $saveCalls = 0;

    public function __construct(?Presupuesto $budget = null, ?\Throwable $saveException = null)
    {
        $this->budget = $budget;
        $this->saveException = $saveException;
    }

    public function findById(string $id): ?Presupuesto
    {
        return $id === '1' ? $this->budget : null;
    }

    public function findByIdForUpdate(string $id): ?Presupuesto
    {
        return $this->findById($id);
    }

    public function findDraftBySolicitudId(string $solicitudId): ?Presupuesto
    {
        return $this->budget !== null
            && $this->budget->getSolicitudId() === $solicitudId
            && $this->budget->getEstado() === 'BORRADOR'
            ? $this->budget
            : null;
    }

    public function findByLastVersion(string $solicitudId): ?Presupuesto
    {
        return $this->budget !== null
            && $this->budget->getSolicitudId() === $solicitudId
            ? $this->budget
            : null;
    }

    public function save(Presupuesto $presupuesto): void
    {
        ++$this->saveCalls;
        if ($this->saveException !== null) {
            throw $this->saveException;
        }
        $this->budget = $presupuesto;
    }

    public function nextNumber(string $anyoAcademico): string
    {
        return 'PRE-2026-000001';
    }

    public function getBudget(): ?Presupuesto
    {
        return $this->budget;
    }
}
