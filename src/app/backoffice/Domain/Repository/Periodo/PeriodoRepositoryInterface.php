<?php

namespace Backoffice\Domain\Repository\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;

interface PeriodoRepositoryInterface
{
    public function findAll(): array;

    public function findById(string $codnum): ?Periodo;

    public function findByAnyoAcademico(string $anyoAcademico): ?Periodo;

    public function findLatest(): ?Periodo;

    public function findOpen(): array;

    public function create(string $descripcion, string $fechaDesde, string $fechaHasta, string $anyoAcademico): ?Periodo;

    public function update(string $codnum, string $descripcion, string $fechaDesde, string $fechaHasta, string $anyoAcademico): void;

    public function open(string $codnum): void;

    public function close(string $codnum): void;
}
