<?php

namespace Backoffice\Application\UseCase\Periodo\Close;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class ClosePeriodoUseCase
{
    /** @var PeriodoRepositoryInterface */
    private $periodos;

    public function __construct(PeriodoRepositoryInterface $periodos)
    {
        $this->periodos = $periodos;
    }

    public function execute(ClosePeriodoCommand $command): Result
    {
        $codnum = $command->getCodnum();
        $periodo = $this->periodos->findById($codnum);
        if ($periodo === null) {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }

        $this->periodos->close($codnum);
        return Result::ok(true);
    }
}
