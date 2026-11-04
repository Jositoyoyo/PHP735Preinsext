<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso;

use Backoffice\Application\ReadModel\TipoCurso\TipoCursoDetailReadModel;
use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoDetailRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\TipoCursoDetailMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;

class OracleTipoCursoDetailRepository implements TipoCursoDetailRepositoryInterface
{
    /** @var PrextTipocurso */
    private $tiposCurso;

    public function __construct(PrextTipocurso $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }

    public function findByCodnum(string $codnum): ?TipoCursoDetailReadModel
    {
        return TipoCursoDetailMapper::mapRow($this->tiposCurso->findOneByCodNum($codnum));
    }
}
