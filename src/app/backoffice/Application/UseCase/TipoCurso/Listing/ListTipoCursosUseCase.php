<?php

namespace Backoffice\Application\UseCase\TipoCurso\Listing;

use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoListRepositoryInterface;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoListResultReadModel;

use Base\Shared\Application\Result\Result;

class ListTipoCursosUseCase
{
    /** @var TipoCursoListRepositoryInterface */
    private $tiposCurso;

    public function __construct(TipoCursoListRepositoryInterface $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }

    public function execute(?TipoCursoListCriteria $criteria = null): Result
    {
        $criteria = $criteria ?: new TipoCursoListCriteria();

        return Result::ok(new TipoCursoListResultReadModel($this->tiposCurso->findAll($criteria)));
    }
}
