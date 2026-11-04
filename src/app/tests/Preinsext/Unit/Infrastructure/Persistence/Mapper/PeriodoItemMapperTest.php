<?php

namespace Tests\Preinsext\Unit\Infrastructure\Persistence\Mapper;

use PHPUnit\Framework\TestCase;
use Preinsext\Infrastructure\Persistence\Mapper\PeriodoReadModelMapper;

class PeriodoItemMapperTest extends TestCase
{
    public function testMapsOracleRowToPeriodoItem(): void
    {
        $periodo = PeriodoReadModelMapper::mapRowToEntity((object) [
            'CODNUM' => ' 42 ',
            'DESCPERIODO' => ' Periodo 2026-2027 ',
            'DATDESDE' => '01/07/2026',
            'DATHASTA' => '30/06/2027',
            'ANY_ANYACA' => ' 2026/27 ',
            'FLGABIERTO' => ' S ',
        ]);

        self::assertNotNull($periodo);
        self::assertSame('42', $periodo->getCodnum());
        self::assertSame('Periodo 2026-2027', $periodo->getDescripcion());
        self::assertSame('01/07/2026', $periodo->getFechaDesde()->format('d/m/Y'));
        self::assertSame('30/06/2027', $periodo->getFechaHasta()->format('d/m/Y'));
        self::assertSame('2026/27', $periodo->getAnyoAcademico());
        self::assertSame('S', $periodo->isAbierto());
    }

    public function testMapsNullRowToNull(): void
    {
        self::assertNull(PeriodoReadModelMapper::mapRowToEntity(null));
    }
}
