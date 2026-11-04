<?php

namespace Backoffice\Application\UseCase\Presupuesto\Issue;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Domain\Exception\ConcurrentPresupuestoModificationException;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\Exception\PresupuestoNotFoundException;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Base\Shared\Application\Result\Result;

class IssuePresupuestoUseCase
{

    /** @var PresupuestoRepositoryInterface */
    private $budgets;
    /** @var TransactionManagerInterface */
    private $transactions;

    public function __construct(
        PresupuestoRepositoryInterface $budgets,
        TransactionManagerInterface $transactions
    ) {
        $this->budgets = $budgets;
        $this->transactions = $transactions;
    }

    public function execute(string $id, string $rowVersion, string $userId): Result
    {
        
        if (!$budget = $this->budgets->findByIdForUpdate($id)) 
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }

        return $this->save($budget, $rowVersion, $userId);
        
    }

    private function save(Presupuesto $budget, string $rowVersion, string $userId): Result
    {
        try {

            $result = $this->transactions->transactional(function () use ($budget, $rowVersion, $userId) 
            {
                $number = $budget->getNumero() ?? $this->budgets->nextNumber($budget->getAnyoAcademico());
                $budget->issue($number, $rowVersion, $userId, new \DateTimeImmutable());
                $this->budgets->save($budget);
                return $budget;
            });

            return Result::ok($result, 'backoffice.presupuestos.messages.issued');

        } catch (PresupuestoNotFoundException $exception) {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        } catch (ConcurrentPresupuestoModificationException $exception) {
            return Result::badRequest('backoffice.presupuestos.messages.concurrent_change');
        } catch (InvalidPresupuestoException $exception) {
            return Result::badRequest($exception->getMessage());
        } catch (\Throwable $exception) {
            return Result::error('backoffice.presupuestos.messages.issue_failed');
        }
    }
}
