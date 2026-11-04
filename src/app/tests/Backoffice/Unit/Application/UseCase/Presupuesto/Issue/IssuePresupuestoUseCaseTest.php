<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\Issue;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\ImmediateTransactionManager;

use Backoffice\Application\UseCase\Presupuesto\Issue\IssuePresupuestoUseCase;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoEstado;
use PHPUnit\Framework\TestCase;

class IssuePresupuestoUseCaseTest extends TestCase
{
    public function testIssuesDraftWithLinesAndPersistsOnlyTheBudget(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(null, '1'),
        ]);
        $budgets = new InMemoryBudgetRepository($budget);
        $useCase = new IssuePresupuestoUseCase($budgets, new ImmediateTransactionManager());

        $result = $useCase->execute('1', '1', '5');

        self::assertTrue($result->isSuccess());
        self::assertSame(PresupuestoEstado::EMITIDO, $budget->getEstado());
        self::assertSame(1, $budgets->saveCalls);
    }

    public function testIssuesWithoutRequestDetailOrPdfGeneration(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(null, '1'),
        ]);
        $budgets = new InMemoryBudgetRepository($budget);
        $useCase = new IssuePresupuestoUseCase($budgets, new ImmediateTransactionManager());

        $result = $useCase->execute('1', '1', '5');

        self::assertTrue($result->isSuccess());
        self::assertSame(1, $budgets->saveCalls);
    }

    public function testDoesNotIssueEmptyDraft(): void
    {
        $budget = PresupuestoTestFactory::draft();
        $budgets = new InMemoryBudgetRepository($budget);
        $useCase = new IssuePresupuestoUseCase($budgets, new ImmediateTransactionManager());

        self::assertFalse($useCase->execute('1', '1', '5')->isSuccess());
        self::assertSame(PresupuestoEstado::BORRADOR, $budget->getEstado());
        self::assertSame(0, $budgets->saveCalls);
    }

    public function testReturnsErrorWhenBudgetPersistenceFails(): void
    {
        $budget = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(null, '1'),
        ]);
        $budgets = new InMemoryBudgetRepository($budget, new \RuntimeException('save failed'));
        $useCase = new IssuePresupuestoUseCase($budgets, new ImmediateTransactionManager());

        $result = $useCase->execute('1', '1', '5');

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.presupuestos.messages.issue_failed', $result->getMessage());
    }
}
