<?php

namespace Backoffice\Application\UseCase\Panel;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class PanelViewUseCase
{
    
    /** @var PeriodoRepositoryInterface */
    private $periodos;

    public function __construct(PeriodoRepositoryInterface $periodos)
    {
        $this->periodos = $periodos;
    }

    public function execute(?string $codnum): Result
    {
        $periodo = !$codnum ? $this->periodos->findLatest() : $this->periodos->findById($codnum);
        return Result::ok($periodo);   
    }

}
