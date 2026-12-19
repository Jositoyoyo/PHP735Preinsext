<?php

namespace Backoffice\Domain\Repository\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;

interface PeriodoRepositoryInterface
{
    public function findAll(): array;

    public function findById(string $codnum): ?Periodo;

    public function findByAnyoAcademico(string $anyoAcademico): ?Periodo;

    public function hasTiposCurso(string $anyoAcademico): bool;

    public function findLatest(): ?Periodo;

    public function findOpen(): array;

    public function create(Periodo $periodo): Periodo;

    public function update(Periodo $periodo): Periodo;

    public function open(string $codnum): void;

    public function close(string $codnum): void;
}
