<?php

namespace Tests\Backoffice\Unit\Application\Service\Solicitud;

use Backoffice\Application\Service\Solicitud\SolicitudCsvExporter;
use Backoffice\Application\ReadModel\Solicitud\SolicitudListItemReadModel;
use PHPUnit\Framework\TestCase;

class SolicitudCsvExporterTest extends TestCase
{
    public function testBuildCsvExportsSolicitudListItemProjection(): void
    {
        $solicitud = new SolicitudListItemReadModel(
            30,
            new \DateTimeImmutable('2026-07-01'),
            new \DateTimeImmutable('2026-07-02'),
            'REF-30',
            'PAS',
            'A123',
            'Ana',
            'Perez',
            'ana@example.test',
            '2026',
            '+34',
            '910000000',
            '+34',
            '600000000',
            'P',
            'Pendiente',
            'Motivo',
            '20',
            'CUR20',
            'Curso espanol',
            'Spanish course',
            'Santander',
            new \DateTimeImmutable('2026-07-01'),
            new \DateTimeImmutable('2026-07-15'),
            60,
            2,
            7,
            2026,
            '52',
            'Tipo ES',
            'Type EN',
            'Pendiente de revision',
            'Pending review',
            new \DateTimeImmutable('2026-08-01'),
            new \DateTimeImmutable('2026-08-15')
        );

        $csv = (new SolicitudCsvExporter())->buildCsv([$solicitud]);
        $csvWithoutBom = substr($csv, 3);
        $lines = explode("\n", trim($csvWithoutBom));

        self::assertStringStartsWith("\xEF\xBB\xBF", $csv);
        self::assertSame([
            'solicitud_codnum', 'solicitud_fecha_alta', 'solicitud_fecha_modificacion', 'solicitud_referencia',
            'tipo_documento_codigo', 'numero_documento', 'nombre', 'apellidos', 'email', 'anyo_academico',
            'pre_telefono', 'telefono', 'pre_movil', 'movil', 'estado_preferencia_id', 'preferencias_observaciones',
            'preferencias_motivos_denegacion', 'curso_codnum', 'curso_codalf', 'curso_nombre_es', 'curso_nombre_en',
            'curso_centro', 'curso_fecha_inicio', 'curso_fecha_fin', 'tipo_curso_codnum', 'tipo_curso_nombre_es',
            'tipo_curso_nombre_en', 'estado_nombre_es', 'estado_nombre_en', 'otra_fecha_inicio', 'otra_fecha_fin',
            'numero_horas', 'numero_semanas', 'mes', 'anio',
        ], str_getcsv($lines[0], ';'));
        self::assertSame([
            '30', '2026-07-01', '2026-07-02', 'REF-30', 'PAS', 'A123', 'Ana', 'Perez', 'ana@example.test', '2026',
            '+34', '910000000', '+34', '600000000', 'P', 'Pendiente', 'Motivo', '20', 'CUR20', 'Curso espanol',
            'Spanish course', 'Santander', '2026-07-01', '2026-07-15', '52', 'Tipo ES', 'Type EN',
            'Pendiente de revision', 'Pending review', '2026-08-01', '2026-08-15', '60', '2', '7', '2026',
        ], str_getcsv($lines[1], ';'));
        self::assertSame(60, $solicitud->getNumeroHoras());
        self::assertSame(2, $solicitud->getNumeroSemanas());
        self::assertSame('7', $solicitud->getMes());
        self::assertSame('2026', $solicitud->getAnio());
    }
}
