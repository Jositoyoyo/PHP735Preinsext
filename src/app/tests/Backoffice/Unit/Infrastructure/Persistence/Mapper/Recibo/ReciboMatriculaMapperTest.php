<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Mapper\Recibo;

use Backoffice\Infrastructure\Persistence\Mapper\Recibo\ReciboMatriculaMapper;
use PHPUnit\Framework\TestCase;

class ReciboMatriculaMapperTest extends TestCase
{
    public function testMapsPaidCardAndExplicitValidity(): void
    {
        $receipt=ReciboMatriculaMapper::mapRowToEntity((object)['refreb'=>'R1','datemi'=>'2026-08-01','impreb'=>'10','datcob'=>'2026-08-02','impcob'=>'10','flginv'=>'N','desid1'=>'CARD']);
        self::assertTrue($receipt->isValid()); self::assertTrue($receipt->isPaid()); self::assertSame('CARD',$receipt->getPaymentMethod());
    }

    public function testMapsInvalidAndUnknownMethodWithoutInferringFromAmount(): void
    {
        $receipt=ReciboMatriculaMapper::mapRowToEntity((object)['refreb'=>'R2','datemi'=>'2026-08-01','impreb'=>'-10','datcob'=>null,'impcob'=>null,'flginv'=>'S','autorizacion4b'=>null,'operacion4b'=>null]);
        self::assertFalse($receipt->isValid()); self::assertNull($receipt->getPaymentMethod()); self::assertSame('-10.00',$receipt->getAmount());
    }

    public function testTreatsUnknownValidityAsInvalid(): void
    {
        $receipt = ReciboMatriculaMapper::mapRowToEntity((object)['refreb'=>'R','datemi'=>'2026-08-01','impreb'=>'10','flginv'=>null]);
        self::assertFalse($receipt->isValid());
    }
}
