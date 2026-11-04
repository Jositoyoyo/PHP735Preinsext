<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Periodo;

use Backoffice\Application\UseCase\Periodo\Listing\PeriodoListCriteria;
use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoListRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Periodo\PeriodoListItemMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;

class OraclePeriodoListRepository implements PeriodoListRepositoryInterface
{
    /** @var PrextPeriodos */
    private $periodosAcademicos;

    public function __construct(PrextPeriodos $periodosAcademicos)
    {
        $this->periodosAcademicos = $periodosAcademicos;
    }

    /**
     * @return \Backoffice\Application\ReadModel\Periodo\PeriodoListItemReadModel[]
     */
    public function findAll(PeriodoListCriteria $criteria): array
    {
        return PeriodoListItemMapper::mapRows($this->periodosAcademicos->findAll());
    }
}
