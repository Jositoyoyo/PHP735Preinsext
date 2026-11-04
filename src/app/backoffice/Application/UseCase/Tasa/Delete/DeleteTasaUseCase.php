<?php

namespace Backoffice\Application\UseCase\Tasa\Delete;

use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Base\Shared\Application\Result\Result;

class DeleteTasaUseCase
{
    
    /** @var TasaRepositoryInterface */ 
    private $tasas;

    public function __construct(TasaRepositoryInterface $tasas)
    {
        $this->tasas = $tasas;
    }

    public function execute(string $id): Result
    {

        if (!$tasa = $this->tasas->findById($id)) 
        {
            return Result::notFound('backoffice.tasas.messages.not_found');
        }

        $this->tasas->remove($tasa->getId());
        return Result::ok(null, 'backoffice.tasas.messages.deleted');

    }
}
