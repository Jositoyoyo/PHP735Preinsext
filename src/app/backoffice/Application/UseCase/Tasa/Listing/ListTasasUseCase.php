<?php

namespace Backoffice\Application\UseCase\Tasa\Listing;

use Backoffice\Application\Abstractions\Persistence\Tasa\TasaListRepositoryInterface;
use Backoffice\Application\ReadModel\Tasa\TasaListResultReadModel;

use Base\Shared\Application\Result\Result;

class ListTasasUseCase
{
    
    /** @var TasaListRepositoryInterface */ 
    private $tasas;

    public function __construct(TasaListRepositoryInterface $tasas)
    {
        $this->tasas = $tasas;
    }
    public function execute(TasaListCriteria $criteria): Result
    {
        if ($criteria->getErrors()) {
            return Result::ok(new TasaListResultReadModel([], 0));
        }
        return Result::ok(
            new TasaListResultReadModel(
                $this->tasas->findByCriteria($criteria), 
                $this->tasas->countByCriteria($criteria)
        ));
    }

    public function executeAll(TasaListCriteria $criteria): Result
    {
        $items = $criteria->getAnyoAcademico() === null || $criteria->getErrors()
            ? [] : $this->tasas->findAllByCriteria($criteria);
        return Result::ok(new TasaListResultReadModel($items, count($items)));
    }
}
