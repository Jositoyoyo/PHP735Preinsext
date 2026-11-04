<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository\Presupuesto;

use Backoffice\Domain\Exception\ConcurrentPresupuestoModificationException;
use Backoffice\Domain\Exception\PresupuestoNotFoundException;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestos;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto\OraclePresupuestoRepository;
use PHPUnit\Framework\TestCase;
use Tests\Backoffice\Unit\Application\Support\Presupuesto\PresupuestoTestFactory;

class OraclePresupuestoRepositoryTest extends TestCase
{
    public function testNewBudgetInsertsHeaderBeforeLines(): void
    {
        $budget = PresupuestoTestFactory::draft();
        $reflection = new \ReflectionProperty($budget, 'id');
        $reflection->setAccessible(true);
        $reflection->setValue($budget, null);
        $calls = [];
        $table = $this->createMock(PrextPresupuestos::class);
        $table->expects(self::once())->method('insertHeader')
            ->willReturnCallback(function () use (&$calls): string {
                $calls[] = 'header';
                return '41';
            });
        $table->expects(self::once())->method('insertLines')
            ->willReturnCallback(function () use (&$calls): void {
                $calls[] = 'lines';
            });

        (new OraclePresupuestoRepository($table))->save($budget);

        self::assertSame(['header', 'lines'], $calls);
        self::assertSame('41', $budget->getId());
    }

    public function testExistingBudgetUpdatesHeaderBeforeReplacingLines(): void
    {
        $budget = PresupuestoTestFactory::draft();
        $budget->replaceDraft([], '1', '2', new \DateTimeImmutable());
        $calls = [];
        $table = $this->createMock(PrextPresupuestos::class);
        $table->expects(self::once())->method('updateHeader')
            ->willReturnCallback(function () use (&$calls): void {
                $calls[] = 'header';
            });
        $table->expects(self::once())->method('replaceLines')
            ->willReturnCallback(function () use (&$calls): void {
                $calls[] = 'lines';
            });

        (new OraclePresupuestoRepository($table))->save($budget);

        self::assertSame(['header', 'lines'], $calls);
    }

    public function testPropagatesNotFoundWithoutReplacingLines(): void
    {
        $budget = PresupuestoTestFactory::draft();
        $budget->replaceDraft([], '1', '2', new \DateTimeImmutable());
        $table = $this->createMock(PrextPresupuestos::class);
        $table->method('updateHeader')
            ->willThrowException(new PresupuestoNotFoundException());
        $table->expects(self::never())->method('replaceLines');

        $this->expectException(PresupuestoNotFoundException::class);
        (new OraclePresupuestoRepository($table))->save($budget);
    }

    public function testPropagatesConflictWithoutReplacingLines(): void
    {
        $budget = PresupuestoTestFactory::draft();
        $budget->replaceDraft([], '1', '2', new \DateTimeImmutable());
        $table = $this->createMock(PrextPresupuestos::class);
        $table->method('updateHeader')
            ->willThrowException(new ConcurrentPresupuestoModificationException());
        $table->expects(self::never())->method('replaceLines');

        $this->expectException(ConcurrentPresupuestoModificationException::class);
        (new OraclePresupuestoRepository($table))->save($budget);
    }
}
