<?php

namespace Backoffice\Application\UseCase\Periodo\Get;

use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoDetailRepositoryInterface;

use Base\Shared\Application\Result\Result;

class GetPeriodoUseCase
{
    /** @var PeriodoDetailRepositoryInterface */
    private $periodos;

    public function __construct(PeriodoDetailRepositoryInterface $periodos)
    {
        $this->periodos = $periodos;
    }

    public function execute(string $codnum): Result
    {
        $periodo = $this->periodos->findById($codnum);
        if ($periodo === null) {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }

        return Result::ok($periodo);
    }
}
