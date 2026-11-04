<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\CancelDraft;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\ImmediateTransactionManager;

use Backoffice\Application\UseCase\Presupuesto\CancelDraft\CancelDraftPresupuestoUseCase;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoEstado;
use PHPUnit\Framework\TestCase;

class CancelDraftPresupuestoUseCaseTest extends TestCase
{
    public function testCancelsAndPersistsDraft(): void
    {
        $budget = PresupuestoTestFactory::draft([PresupuestoTestFactory::manualLine(null, '1')]);
        $budget->issue('PRE-2026-000001', '1', '5', new \DateTimeImmutable());
        $budget->markSent('1', new \DateTimeImmutable());
        $budgets = new InMemoryBudgetRepository($budget);
        $useCase = new CancelDraftPresupuestoUseCase(
            $budgets,
            new ImmediateTransactionManager()
        );

        $result = $useCase->execute('1');

        self::assertTrue($result->isSuccess());
        self::assertSame(PresupuestoEstado::ANULADO, $budget->getEstado());
        self::assertSame(1, $budgets->saveCalls);
    }

    public function testReturnsNotFoundForUnknownBudget(): void
    {
        $useCase = new CancelDraftPresupuestoUseCase(
            new InMemoryBudgetRepository(),
            new ImmediateTransactionManager()
        );

        self::assertSame(404, $useCase->execute('1')->getStatusCode());
    }
}
