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
        return Result::ok(
            new TasaListResultReadModel(
                $this->tasas->findByCriteria($criteria), 
                $this->tasas->countByCriteria($criteria)
        ));
    }
}
