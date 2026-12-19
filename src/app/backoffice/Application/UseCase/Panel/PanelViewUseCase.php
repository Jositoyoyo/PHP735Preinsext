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
        $periodos = $this->periodos->findAll();
        $periodo = null;
        foreach ($periodos as $item) {
            if ($codnum !== null && (string) $item->getCodnum() === (string) $codnum) {
                $periodo = $item;
                break;
            }
        }
        return Result::ok(['periodo' => $periodo, 'periodos' => $periodos]);
    }

}
