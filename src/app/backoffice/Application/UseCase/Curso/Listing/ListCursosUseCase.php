<?php

namespace Backoffice\Application\UseCase\Curso\Listing;

use Backoffice\Application\Abstractions\Persistence\Curso\CursoListRepositoryInterface;
use Backoffice\Application\ReadModel\Curso\CursoListResultReadModel;

use Base\Shared\Application\Result\Result;

class ListCursosUseCase
{
    /** @var CursoListRepositoryInterface */
    private $cursos;

    public function __construct(CursoListRepositoryInterface $cursos)
    {
        $this->cursos = $cursos;
    }

    public function execute(CursoListCriteria $criteria): Result
    {
        return Result::ok(new CursoListResultReadModel($criteria->getErrors() ? [] : $this->cursos->findByCriteria($criteria)));
    }
}
