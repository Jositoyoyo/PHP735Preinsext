<?php

namespace Backoffice\Application\UseCase\Presupuesto\CreateRevision;

use Backoffice\Application\Abstractions\Persistence\Transaction\TransactionManagerInterface;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Base\Shared\Application\Result\Result;

class CreateRevisionPresupuestoUseCase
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

    public function execute(string $solicitudId, string $userId): Result
    {
        // si existe un borrador o emitido de presupuesto
        if ($this->budgets->findDraftBySolicitudId($solicitudId)) 
        {
            return Result::badRequest('backoffice.presupuestos.messages.draft_exists');
        }

        // ultima version de presupuesto
        if (!$source = $this->budgets->findByLastVersion($solicitudId)) 
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }

        return $this->createRevision($source, $userId);

    }

    private function createRevision(Presupuesto $source, string $userId): Result
    {
        try {
            $revision = $source->createRevision($userId, new \DateTimeImmutable());
            $this->transactions->transactional(function () use ($revision): void {
                $this->budgets->save($revision);
            });
            return Result::created($revision, 'backoffice.presupuestos.messages.revision_created');
        } catch (InvalidPresupuestoException $exception) {
            return Result::badRequest($exception->getMessage());
        } catch (\Throwable $exception) {
            return Result::error('backoffice.presupuestos.messages.create_failed');
        }
    }
}
