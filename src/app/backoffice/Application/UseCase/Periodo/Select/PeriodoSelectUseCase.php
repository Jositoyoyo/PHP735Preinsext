<?php

namespace Backoffice\Application\UseCase\Periodo\Select;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class PeriodoSelectUseCase
{

    /** @var PeriodoRepositoryInterface */
    private $periodos;

    public function __construct(PeriodoRepositoryInterface $periodos) 
    {
        $this->periodos = $periodos;
    }

    public function execute(?string $codnum): Result
    {
        
        if ($codnum === null) 
        {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }

        if (!$periodo = $this->periodos->findById($codnum)) 
        {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }

        return Result::ok($periodo);

    }
}
