<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Mapper;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Backoffice\Infrastructure\Persistence\Mapper\Presupuesto\PresupuestoDocumentMapper;
use PHPUnit\Framework\TestCase;

class PresupuestoDocumentMapperTest extends TestCase
{
    public function testMapsOracleRowToDocumentData(): void
    {
        $document = PresupuestoDocumentMapper::mapRow((object) [
            'CODNUM' => ' 41 ',
            'PRESUPUESTO_CODNUM' => ' 17 ',
            'VERSION' => ' 3 ',
            'NOMBRE' => ' presupuesto-17.pdf ',
            'RUTA' => ' presupuestos/17/presupuesto-17.pdf ',
            'MIME_TYPE' => ' application/pdf ',
            'TAMANO' => ' 1024 ',
            'SHA256' => ' abc123 ',
            'FECHA_CREACION' => ' 2026-08-07 10:30:00 ',
        ]);

        self::assertInstanceOf(PresupuestoPdf::class, $document);
        self::assertSame('41', $document->getId());
        self::assertSame('17', $document->getPresupuestoId());
        self::assertSame('3', $document->getVersion());
        self::assertSame('presupuesto-17.pdf', $document->getFilename());
        self::assertSame('presupuestos/17/presupuesto-17.pdf', $document->getPath());
        self::assertSame('application/pdf', $document->getMimeType());
        self::assertSame(1024, $document->getSize());
        self::assertSame('abc123', $document->getSha256());
        self::assertSame(
            '2026-08-07 10:30:00',
            $document->getFechaCreacion()->format('Y-m-d H:i:s')
        );
    }

    public function testMapsMissingRowToNull(): void
    {
        self::assertNull(PresupuestoDocumentMapper::mapRow(null));
    }
}
