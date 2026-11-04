<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\Abstractions\Repository\PeriodoAcademicoRepositoryInterface;
use Preinsext\Application\ReadModel\PeriodoReadModel;
use Preinsext\Infrastructure\Persistence\Mapper\PeriodoReadModelMapper;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextPeriodos;

class OraclePeriodoAcademicoRepository implements PeriodoAcademicoRepositoryInterface
{
    /** @var PrextPeriodos */
    private $periodos;

    public function __construct(PrextPeriodos $periodos)
    {
        $this->periodos = $periodos;
    }
    public function findLatest(): ?PeriodoReadModel
    {
        return PeriodoReadModelMapper::mapRowToEntity($this->periodos->findLatest());
    }
}
