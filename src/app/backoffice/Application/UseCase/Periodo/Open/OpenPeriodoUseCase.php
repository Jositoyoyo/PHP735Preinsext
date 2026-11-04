<?php

namespace Backoffice\Application\UseCase\Periodo\Open;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class OpenPeriodoUseCase
{
    /** @var PeriodoRepositoryInterface */
    private $periodos;

    public function __construct(PeriodoRepositoryInterface $periodos)
    {
        $this->periodos = $periodos;
    }

    public function execute(OpenPeriodoCommand $command): Result
    {
        $codnum = $command->getCodnum();
        $periodo = $this->periodos->findById($codnum);
        if ($periodo === null) {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }

        if (count($this->periodos->findOpen()) > 0) {
            return Result::badRequest('backoffice.periodos.messages.open_period_exists');
        }

        $this->periodos->open($codnum);
        return Result::ok(true);
    }
}
