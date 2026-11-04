<?php

namespace Backoffice\Application\UseCase\Presupuesto\History;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoHistoryRepositoryInterface;
use Base\Shared\Application\Result\Result;

class PresupuestoHistoryUseCase
{
    
    /** @var PresupuestoHistoryRepositoryInterface */
    private $history;

    public function __construct(PresupuestoHistoryRepositoryInterface $history)
    {
        $this->history = $history;
    }

    public function execute(string $solicitudId): Result
    {
        $history = $this->history->findBySolicitudId($solicitudId);
        return Result::ok($history);
    }

}
