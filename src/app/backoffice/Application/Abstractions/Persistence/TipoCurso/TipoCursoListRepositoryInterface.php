<?php

namespace Backoffice\Application\Abstractions\Persistence\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Listing\TipoCursoListCriteria;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoListItemReadModel;

interface TipoCursoListRepositoryInterface
{
    /** @return TipoCursoListItemReadModel[] */
    public function findAll(TipoCursoListCriteria $criteria): array;
}
