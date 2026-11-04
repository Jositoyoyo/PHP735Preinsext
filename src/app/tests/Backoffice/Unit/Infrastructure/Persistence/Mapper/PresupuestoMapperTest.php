<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Mapper;

use Backoffice\Infrastructure\Persistence\Mapper\Presupuesto\PresupuestoMapper;
use PHPUnit\Framework\TestCase;

class PresupuestoMapperTest extends TestCase
{
    public function testMapsOracleShortYearDatesWithoutUsingAutomaticParsing(): void
    {
        $budget = PresupuestoMapper::map((object) [
            'codnum' => '1',
            'solicitud_codnum' => '10',
            'numero' => null,
            'version' => '1',
            'estado' => 'BORRADOR',
            'moneda' => 'EUR',
            'anyo_academico' => '2022-23',
            'destinatario_nombre' => 'Student',
            'destinatario_email' => 'student@example.test',
            'idioma' => 'es',
            'curso_codigo' => '653M',
            'curso_nombre' => 'Course',
            'tipo_curso_codigo' => null,
            'fecha_inicio_curso' => '22/08/01',
            'fecha_fin_curso' => '22/08/15',
            'alojamiento_tipo' => null,
            'fecha_entrada_aloj' => null,
            'fecha_salida_aloj' => null,
            'noches' => null,
            'observaciones' => null,
            'row_version' => '1',
            'creado_por' => '5',
            'actualizado_por' => null,
            'emitido_por' => null,
            'enviado_por' => null,
            'fecha_creacion' => '22/07/28 10:00:00',
            'fecha_actualizacion' => '22/07/28 10:00:00',
            'fecha_emision' => null,
            'fecha_envio' => null,
        ], [(object) [
            'codnum' => '4',
            'orden' => '1',
            'tasa_codnum' => '7',
            'concepto_presupuesto' => 'MATRICULA',
            'descripcion' => 'Course',
            'cantidad' => '1',
            'precio_unitario' => '10.00',
        ]]);

        self::assertSame('2022-08-01', $budget->getFechaInicioCurso()->format('Y-m-d'));
        self::assertSame('2022-08-15', $budget->getFechaFinCurso()->format('Y-m-d'));
        self::assertSame('2022-07-28 10:00:00', $budget->getFechaCreacion()->format('Y-m-d H:i:s'));
        self::assertSame('10', $budget->getSolicitudId());
        self::assertSame('1', $budget->getVersion());
        self::assertSame('1', $budget->getRowVersion());
        self::assertSame('5', $budget->getCreadoPor());
        self::assertSame(
            'MATRICULA',
            $budget->getLineas()[0]->getConceptoPresupuesto()
        );
    }
}
