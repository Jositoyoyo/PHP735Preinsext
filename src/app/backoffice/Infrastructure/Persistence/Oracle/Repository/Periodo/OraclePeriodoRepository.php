<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Backoffice\Domain\Repository\Periodo\PeriodoTieneTiposCursoException;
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

    public function create(Periodo $periodo): Periodo
    {
        try {
            $saved = PeriodoMapper::mapRowToEntity($this->periodosAcademicos->create($this->toArray($periodo)));
        } catch (\Throwable $exception) {
            $this->rethrowPersistenceError($exception);
        }
        if ($saved === null) {
            throw new \RuntimeException('Created period could not be loaded.');
        }
        return $saved;
    }

    public function update(Periodo $periodo): Periodo
    {
        if ($periodo->getCodnum() === null) {
            throw new \InvalidArgumentException('Cannot update a period without an identifier.');
        }
        try {
            $this->periodosAcademicos->update($this->toArray($periodo));
        } catch (\Throwable $exception) {
            $this->rethrowPersistenceError($exception);
        }
        $saved = $this->findById($periodo->getCodnum());
        if ($saved === null) {
            throw new \RuntimeException('Updated period could not be loaded.');
        }
        return $saved;
    }

    private function toArray(Periodo $periodo): array
    {
        return [
            'codnum' => $periodo->getCodnum(),
            'descripcion' => $periodo->getDescripcion(),
            'fecha_desde' => $periodo->getFechaDesde()->format('Y-m-d'),
            'fecha_hasta' => $periodo->getFechaHasta()->format('Y-m-d'),
            'anyo_academico' => $periodo->getAnyoAcademico(),
        ];
    }

    private function rethrowPersistenceError(\Throwable $exception): void
    {
        $message = $exception->getMessage();
        if (stripos($message, 'ORA-00001') !== false && preg_match('/\bPREXT_PERIODOS_UK1\b/i', $message)) {
            throw new DuplicatePeriodoException('Academic year already exists.', 0, $exception);
        }
        if (stripos($message, 'ORA-02292') !== false && preg_match('/\bPREXT_TIPOSCURSO_FK1\b/i', $message)) {
            throw new PeriodoTieneTiposCursoException('Academic year has course types.', 0, $exception);
        }
        throw $exception;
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
