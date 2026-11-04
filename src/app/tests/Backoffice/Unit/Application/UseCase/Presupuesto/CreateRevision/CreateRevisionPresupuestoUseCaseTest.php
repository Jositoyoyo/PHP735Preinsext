<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\CreateRevision;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemoryBudgetRepository;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\ImmediateTransactionManager;

use Backoffice\Application\UseCase\Presupuesto\CreateRevision\CreateRevisionPresupuestoUseCase;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoEstado;
use PHPUnit\Framework\TestCase;

class CreateRevisionPresupuestoUseCaseTest extends TestCase
{
    public function testCreatesDraftRevisionWithNewLineIdentities(): void
    {
        $source = PresupuestoTestFactory::draft([
            PresupuestoTestFactory::manualLine(20, '1'),
        ]);
        $source->issue('PRE-2026-000001', '1', '5', new \DateTimeImmutable());
        $budgets = new InMemoryBudgetRepository($source);
        $useCase = new CreateRevisionPresupuestoUseCase(
            $budgets,
            new ImmediateTransactionManager()
        );

        $result = $useCase->execute('10', '7');
        $revision = $budgets->getBudget();

        self::assertTrue($result->isSuccess());
        self::assertSame(PresupuestoEstado::BORRADOR, $revision->getEstado());
        self::assertSame('2', $revision->getVersion());
        self::assertNull($revision->getLineas()[0]->getId());
        self::assertSame('10.00', $revision->getTotal());
    }
}
