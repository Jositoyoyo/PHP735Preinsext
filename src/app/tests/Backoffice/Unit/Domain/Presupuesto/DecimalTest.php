<?php

namespace Tests\Backoffice\Unit\Domain\Presupuesto;

use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\ValueObject\Decimal;
use PHPUnit\Framework\TestCase;

class DecimalTest extends TestCase
{
    public function testNormalizesAndCalculatesWithoutFloats(): void
    {
        self::assertSame('12.30', Decimal::normalize('0012,3'));
        self::assertSame('12.31', Decimal::add('10.10', '2.21'));
        self::assertSame('8.00', Decimal::subtract('10.00', '2.00'));
        self::assertSame('29.97', Decimal::multiply('9.99', 3));
    }

    public function testRejectsMoreThanTwoDecimals(): void
    {
        $this->expectException(InvalidPresupuestoException::class);
        Decimal::normalize('1.001');
    }
}
