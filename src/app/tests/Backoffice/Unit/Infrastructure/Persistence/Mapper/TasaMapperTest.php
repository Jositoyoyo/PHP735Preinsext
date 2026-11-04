<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Mapper;

use Backoffice\Application\ReadModel\Tasa\TasaDetailReadModel;
use Backoffice\Application\ReadModel\Tasa\TasaListItemReadModel;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\TasaDetailMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\TasaListItemMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\TasaMapper;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\UxxiTasaRowMapper;
use PHPUnit\Framework\TestCase;

class TasaMapperTest extends TestCase
{
    public function testMapsFinalOracleRowToDomain(): void
    {
        $tasa = TasaMapper::mapRow($this->row());

        self::assertInstanceOf(Tasa::class, $tasa);
        self::assertSame('UXXI-10', $tasa->getUxxiId());
        self::assertSame('Tuition fee', $tasa->getDescripcionIngles());
        self::assertSame('MATRICULA', $tasa->getConceptoPresupuesto());
        self::assertSame('CEFE', $tasa->getAmbitoPresupuesto());
    }

    public function testMapsFinalOracleRowToDetail(): void
    {
        $detail = TasaDetailMapper::mapRow($this->row());

        self::assertInstanceOf(TasaDetailReadModel::class, $detail);
        self::assertSame('Matrícula', $detail->getDescripcion());
        self::assertSame('Tuition fee', $detail->getDescripcionIngles());
    }

    public function testMapsFinalOracleRowsToListItems(): void
    {
        $items = TasaListItemMapper::mapRows([$this->row()]);

        self::assertCount(1, $items);
        self::assertInstanceOf(TasaListItemReadModel::class, $items[0]);
        self::assertSame('Tuition fee', $items[0]->getDescripcionIngles());
    }

    public function testMapsConfirmedUxxiProjection(): void
    {
        $rows = UxxiTasaRowMapper::mapRows([(object) [
            'CODNUM' => ' UXXI-10 ',
            'PLA_CODALF' => 'A001',
            'DESID1' => 'Matrícula',
            'DESID3' => ' Tuition fee ',
            'IMPECO' => '100',
            'ACE_CODNUM' => '7',
            'CIM_TIPCIM' => 'D',
            'CIM_CODNUM' => '550',
            'ANY_ANYACA' => '2026-27',
        ]]);

        self::assertCount(1, $rows);
        self::assertSame('UXXI-10', $rows[0]->getUxxiId());
        self::assertSame('Tuition fee', $rows[0]->getDescripcionIngles());
        self::assertSame('550', $rows[0]->getCimCodigo());
    }

    private function row(): object
    {
        return (object) [
            'CODNUM' => '10',
            'UXXI_ID' => ' UXXI-10 ',
            'CURSO_CODIGO' => 'A001',
            'ANYO_ACADEMICO' => '2026-27',
            'DESCRIPCION' => 'Matrícula',
            'DESCRIPCION_INGLES' => ' Tuition fee ',
            'IMPORTE' => '100.00',
            'ORIGEN' => 'UXXI',
            'FECHA_IMPORTACION' => '2026-07-30 10:00:00',
            'FECHA_CREACION' => '2026-07-30 10:00:00',
            'FECHA_ACTUALIZACION' => '2026-07-30 10:00:00',
            'CONCEPTO_PRESUPUESTO' => 'MATRICULA',
            'AMBITO_PRESUPUESTO' => 'CEFE',
        ];
    }
}
