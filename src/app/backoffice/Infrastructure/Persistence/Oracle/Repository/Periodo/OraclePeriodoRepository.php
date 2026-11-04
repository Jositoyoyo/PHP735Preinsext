<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Periodo\PeriodoMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;

class OraclePeriodoRepository implements PeriodoRepositoryInterface
{
    /** @var PrextPeriodos */
    private $periodosAcademicos;

    public function __construct(PrextPeriodos $periodosAcademicos)
    {
        $this->periodosAcademicos = $periodosAcademicos;
    }

    public function findAll(): array
    {
        return PeriodoMapper::mapRowsToEntity($this->periodosAcademicos->findAll());
    }

    public function findById(string $codnum): ?Periodo
    {
        return PeriodoMapper::mapRowToEntity($this->periodosAcademicos->findById($codnum));
    }

    public function findLatest(): ?Periodo
    {
        return PeriodoMapper::mapRowToEntity($this->periodosAcademicos->findLatest());
    }

    public function findOpen(): array
    {
        return PeriodoMapper::mapRowsToEntity($this->periodosAcademicos->findOpen());
    }

    public function create(string $descripcion, string $fechaDesde, string $fechaHasta, string $anyoAcademico): ?Periodo
    {
        return PeriodoMapper::mapRowToEntity(
            $this->periodosAcademicos->create($descripcion, $fechaDesde, $fechaHasta, $anyoAcademico)
        );
    }

    public function update(string $codnum, string $descripcion, string $fechaDesde, string $fechaHasta, string $anyoAcademico): void
    {
        $this->periodosAcademicos->update($codnum, $descripcion, $fechaDesde, $fechaHasta, $anyoAcademico);
    }

    public function open(string $codnum): void
    {
        $this->periodosAcademicos->closeAll();
        $this->periodosAcademicos->open($codnum);
    }

    public function close(string $codnum): void
    {
        $this->periodosAcademicos->close($codnum);
    }
}
