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
            null,
            null
        );

        $csv = (new SolicitudCsvExporter())->buildCsv([$solicitud]);
        $csvWithoutBom = substr($csv, 3);
        $lines = explode("\n", trim($csvWithoutBom));

        self::assertStringStartsWith("\xEF\xBB\xBF", $csv);
        self::assertStringContainsString('solicitud_codnum;solicitud_fecha_alta;solicitud_fecha_modificacion;solicitud_referencia;tipo_documento_codigo', $lines[0]);
        self::assertStringContainsString('estado_nombre_es;estado_nombre_en;estado_preferencia', $lines[0]);
        self::assertStringContainsString('30;2026-07-01;2026-07-02;REF-30;PAS', $lines[1]);
        self::assertStringContainsString('A123;"PAS A123";Ana;Perez;"Ana Perez"', $lines[1]);
        self::assertStringContainsString('CUR20;"Curso espanol";"Spanish course";"Curso espanol";Santander', $lines[1]);
        self::assertStringEndsWith('"Pendiente de revision";"Pending review";"Pendiente de revision"', $lines[1]);
        self::assertSame(60, $solicitud->getNumeroHoras());
        self::assertSame(2, $solicitud->getNumeroSemanas());
        self::assertSame('7', $solicitud->getMes());
        self::assertSame('2026', $solicitud->getAnio());
    }
}
