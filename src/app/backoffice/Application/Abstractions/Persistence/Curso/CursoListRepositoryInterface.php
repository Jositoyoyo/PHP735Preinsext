<?php

namespace Backoffice\Application\Abstractions\Persistence\Curso;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Application\ReadModel\Curso\CursoListItemReadModel;

interface CursoListRepositoryInterface
{
    /** @return CursoListItemReadModel[] */
    public function findByCriteria(CursoListCriteria $criteria): array;
}
