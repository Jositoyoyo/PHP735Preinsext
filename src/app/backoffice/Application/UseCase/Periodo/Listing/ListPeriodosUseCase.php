<?php

namespace Backoffice\Application\UseCase\Periodo\Listing;

use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoListRepositoryInterface;
use Backoffice\Application\ReadModel\Periodo\PeriodoListResultReadModel;

use Base\Shared\Application\Result\Result;

class ListPeriodosUseCase
{
    /** @var PeriodoListRepositoryInterface */
    private $periodos;

    public function __construct(PeriodoListRepositoryInterface $periodos)
    {
        $this->periodos = $periodos;
    }

    public function execute(?PeriodoListCriteria $criteria = null): Result
    {
        $criteria = $criteria ?: new PeriodoListCriteria();

        return Result::ok(new PeriodoListResultReadModel($this->periodos->findAll($criteria)));
    }
}
