<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo;

use Backoffice\Application\ReadModel\Periodo\PeriodoDetailReadModel;
use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoDetailRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Periodo\PeriodoDetailMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;

class OraclePeriodoDetailRepository implements PeriodoDetailRepositoryInterface
{
    /** @var PrextPeriodos */
    private $periodosAcademicos;

    public function __construct(PrextPeriodos $periodosAcademicos)
    {
        $this->periodosAcademicos = $periodosAcademicos;
    }

    public function findById(string $codnum): ?PeriodoDetailReadModel
    {
        return PeriodoDetailMapper::mapRow($this->periodosAcademicos->findById($codnum));
    }
}
