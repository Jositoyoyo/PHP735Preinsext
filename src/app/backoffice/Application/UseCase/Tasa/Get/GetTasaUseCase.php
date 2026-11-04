<?php

namespace Backoffice\Application\UseCase\Tasa\Get;

use Backoffice\Application\Abstractions\Persistence\Tasa\TasaDetailRepositoryInterface;

use Base\Shared\Application\Result\Result;

class GetTasaUseCase
{
    /** @var TasaDetailRepositoryInterface */ 
    private $tasas;

    public function __construct(TasaDetailRepositoryInterface $tasas) 
    { 
        $this->tasas = $tasas; 
    }

    public function execute(string $id): Result
    {
        $tasa = $this->tasas->findById($id);
        return $tasa === null
            ? Result::notFound('backoffice.tasas.messages.not_found')
            : Result::ok($tasa);
    }
}
