<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Presupuesto\SelectableTasa;

use Tests\Backoffice\Unit\Application\Support\Presupuesto\InMemorySelectablePresupuestoTasaRepository;

use Backoffice\Application\UseCase\Presupuesto\SelectableTasa\ListSelectablePresupuestoTasasUseCase;
use Backoffice\Application\ReadModel\Presupuesto\SelectablePresupuestoTasaReadModel;
use PHPUnit\Framework\TestCase;

class ListSelectablePresupuestoTasasUseCaseTest extends TestCase
{
    public function testReturnsEverySelectableRate(): void
    {
        $rates = [new SelectablePresupuestoTasaReadModel(7, 'MATRICULA', 'Course', '20.00')];
        $result = (new ListSelectablePresupuestoTasasUseCase(
            new InMemorySelectablePresupuestoTasaRepository($rates)
        ))->execute('2026-27');

        self::assertTrue($result->isSuccess());
        self::assertSame($rates, $result->getData());
    }

    public function testReturnsControlledFailureWhenCatalogCannotBeRead(): void
    {
        $result = (new ListSelectablePresupuestoTasasUseCase(
            new InMemorySelectablePresupuestoTasaRepository([], true)
        ))->execute('2026-27');

        self::assertTrue($result->isFailure());
        self::assertSame(
            'backoffice.presupuestos.messages.rates_load_failed',
            $result->getMessage()
        );
    }
}
