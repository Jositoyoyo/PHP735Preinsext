<?php

namespace Backoffice\Application\UseCase\Presupuesto\Unlock;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Base\Shared\Application\Result\Result;

class UnlockPresupuestoUseCase
{

    /** @var PresupuestoRepositoryInterface */
    private $budgets;
    /** @var TransactionManagerInterface */
    private $transactions;

    public function __construct(PresupuestoRepositoryInterface $budgets, TransactionManagerInterface $transactions) 
    {
        $this->budgets = $budgets;
        $this->transactions = $transactions;
    }

    public function execute(string $id, string $rowVersion, string $userId): Result
    {

        if(!$budget = $this->budgets->findByIdForUpdate($id)) 
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }
       
        return $this->unlock($rowVersion, $userId, $budget);
    }

    private function unlock(string $rowVersion, string $userId, Presupuesto $budget): Result
    {
        try {

            $budget = $this->transactions->transactional(function () use ($rowVersion, $userId, $budget): Presupuesto
            {

                $budget->unlock($rowVersion, $userId, new \DateTimeImmutable());
                $this->budgets->save($budget);
                return $budget;

            });
            return Result::ok($budget, 'backoffice.presupuestos.messages.unlocked');
        } catch (\Throwable $exception) {
            return Result::error('backoffice.presupuestos.messages.save_failed');
        }
    }
}
