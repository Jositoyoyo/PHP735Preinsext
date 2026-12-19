<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Listing\TipoCursoListCriteria;
use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoListRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\TipoCurso\TipoCursoListItemMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTipocurso;

class OracleTipoCursoListRepository implements TipoCursoListRepositoryInterface
{
    /** @var PrextTipocurso */
    private $tiposCurso;

    public function __construct(PrextTipocurso $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }

    public function findAll(TipoCursoListCriteria $criteria): array
    {
        $rows = $criteria->onlyActive()
            ? $this->tiposCurso->findActive($criteria->getAnyAnyaca())
            : $this->tiposCurso->findAll($criteria->getAnyAnyaca());

        return TipoCursoListItemMapper::mapRows($rows);
    }
}
