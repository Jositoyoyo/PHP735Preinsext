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

    public function findByAnyoAcademico(string $anyoAcademico): ?Periodo
    {
        return PeriodoMapper::mapRowToEntity($this->periodosAcademicos->findByAnyoAcademico($anyoAcademico));
    }

    public function hasTiposCurso(string $anyoAcademico): bool
    {
        return $this->periodosAcademicos->hasTiposCurso($anyoAcademico);
    }

    public function findLatest(): ?Periodo
    {
        return PeriodoMapper::mapRowToEntity($this->periodosAcademicos->findLatest());
    }

    public function findOpen(): array
    {
        return PeriodoMapper::mapRowsToEntity($this->periodosAcademicos->findOpen());
    }

    public function create(Periodo $periodo): void
    {
        $this->periodosAcademicos->create([
            'descripcion' => $periodo->getDescripcion(),
            'fecha_desde' => $periodo->getFechaDesde(),
            'fecha_hasta' => $periodo->getFechaHasta(),
            'anyo_academico' => $periodo->getAnyoAcademico(),
        ]);
    }

    public function update(Periodo $periodo): void
    {
        $this->periodosAcademicos->update([
            'codnum' => $periodo->getCodnum(),
            'descripcion' => $periodo->getDescripcion(),
            'fecha_desde' => $periodo->getFechaDesde(),
            'fecha_hasta' => $periodo->getFechaHasta(),
            'anyo_academico' => $periodo->getAnyoAcademico(),
        ]);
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
