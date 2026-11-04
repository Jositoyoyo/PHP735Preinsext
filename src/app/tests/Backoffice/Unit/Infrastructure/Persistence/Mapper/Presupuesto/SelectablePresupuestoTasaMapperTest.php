<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Mapper\Presupuesto;

use Backoffice\Infrastructure\Persistence\Mapper\Presupuesto\SelectablePresupuestoTasaMapper;
use PHPUnit\Framework\TestCase;

class SelectablePresupuestoTasaMapperTest extends TestCase
{
    public function testMapsTrimmedSelectableBudgetRates(): void
    {
        $items = SelectablePresupuestoTasaMapper::mapRows([(object) [
            'codnum' => ' 7 ',
            'concepto_presupuesto' => ' MATRICULA ',
            'descripcion' => ' Course ',
            'importe' => ' 10.00 ',
        ]]);

        self::assertCount(1, $items);
        self::assertSame('7', $items[0]->getId());
        self::assertSame('MATRICULA', $items[0]->getConceptoPresupuesto());
        self::assertSame('Course', $items[0]->getDescripcion());
        self::assertSame('10.00', $items[0]->getImporte());
    }
}
