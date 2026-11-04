<?php

namespace Backoffice\Application\UseCase\Presupuesto\CancelDraft;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\Exception\ConcurrentPresupuestoModificationException;
use Backoffice\Domain\Exception\PresupuestoNotFoundException;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Base\Shared\Application\Result\Result;

class CancelDraftPresupuestoUseCase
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

    public function execute(string $id): Result
    {

        if (!$budget = $this->budgets->findById($id))
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }
        
        return $this->save($budget);

    }

    private function save(Presupuesto $budget): Result
    {
        try {
            $this->transactions->transactional(function () use ($budget): void 
            {
                $budget->cancelDraft();
                $this->budgets->save($budget);
            });
            return Result::ok($budget, 'backoffice.presupuestos.messages.cancelled');
        } catch (PresupuestoNotFoundException $exception) {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        } catch (ConcurrentPresupuestoModificationException $exception) {
            return Result::badRequest('backoffice.presupuestos.messages.concurrent_change');
        } catch (InvalidPresupuestoException $exception) {
            return Result::badRequest($exception->getMessage());
        } catch (\Throwable $exception) {
            return Result::error('backoffice.presupuestos.messages.save_failed');
        }
    }
}
