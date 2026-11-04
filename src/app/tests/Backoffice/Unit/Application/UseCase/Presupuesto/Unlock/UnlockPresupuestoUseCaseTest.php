<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\Unlock;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\ImmediateTransactionManager;

use Backoffice\Application\UseCase\Presupuesto\Unlock\UnlockPresupuestoUseCase;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoEstado;
use PHPUnit\Framework\TestCase;

class UnlockPresupuestoUseCaseTest extends TestCase
{
    public function testUnlocksAndPersistsIssuedBudget(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(1, '1'),
        ]);
        $budget->issue('PRE-2026-000001', '1', '5', new \DateTimeImmutable());
        $budgets = new InMemoryBudgetRepository($budget);
        $useCase = new UnlockPresupuestoUseCase(
            $budgets,
            new ImmediateTransactionManager()
        );

        $result = $useCase->execute(1, '2', '5');

        self::assertTrue($result->isSuccess());
        self::assertSame(PresupuestoEstado::BORRADOR, $budget->getEstado());
        self::assertSame('3', $budget->getRowVersion());
        self::assertSame(1, $budgets->saveCalls);
    }

    public function testRejectsBudgetThatIsNotIssued(): void
    {
        $budget = PresupuestoTestFactory::draft();
        $useCase = new UnlockPresupuestoUseCase(
            new InMemoryBudgetRepository($budget),
            new ImmediateTransactionManager()
        );

        self::assertFalse($useCase->execute(1, '1', '5')->isSuccess());
        self::assertSame(PresupuestoEstado::BORRADOR, $budget->getEstado());
    }

    public function testRejectsStaleVersion(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(1, '1'),
        ]);
        $budget->issue('PRE-2026-000001', '1', '5', new \DateTimeImmutable());
        $useCase = new UnlockPresupuestoUseCase(
            new InMemoryBudgetRepository($budget),
            new ImmediateTransactionManager()
        );

        $result = $useCase->execute(1, '99', '5');

        self::assertFalse($result->isSuccess());
        self::assertSame(
            'backoffice.presupuestos.messages.save_failed',
            $result->getMessage()
        );
        self::assertSame(PresupuestoEstado::EMITIDO, $budget->getEstado());
    }
}
