<?php

namespace Tests\Backoffice\Unit\Infrastructure\Persistence\Oracle\Repository\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextPresupuestoDocuments;
use Backoffice\Infrastructure\Persistence\Oracle\Repository\Presupuesto\OraclePresupuestoDocumentRepository;
use PHPUnit\Framework\TestCase;

class OraclePresupuestoDocumentRepositoryTest extends TestCase
{
    public function testFindsAndMapsDocumentByPresupuestoId(): void
    {
        $table = $this->createMock(PrextPresupuestoDocuments::class);
        $table->expects(self::once())
            ->method('findByBudget')
            ->with('17')
            ->willReturn((object) [
                'codnum' => '41',
                'presupuesto_codnum' => '17',
                'version' => '3',
                'nombre' => 'presupuesto-17.pdf',
                'ruta' => 'presupuestos/17/presupuesto-17.pdf',
                'mime_type' => 'application/pdf',
                'tamano' => '1024',
                'sha256' => 'abc123',
                'fecha_creacion' => '2026-08-07 10:30:00',
            ]);

        $document = (new OraclePresupuestoDocumentRepository($table))
            ->findByPresupuestoId('17');

        self::assertInstanceOf(PresupuestoPdf::class, $document);
        self::assertSame('41', $document->getId());
        self::assertSame('17', $document->getPresupuestoId());
        self::assertSame('presupuesto-17.pdf', $document->getFilename());
        self::assertSame(1024, $document->getSize());
    }

    public function testReturnsNullWhenDocumentDoesNotExist(): void
    {
        $table = $this->createMock(PrextPresupuestoDocuments::class);
        $table->expects(self::once())
            ->method('findByBudget')
            ->with('17')
            ->willReturn(null);

        $document = (new OraclePresupuestoDocumentRepository($table))
            ->findByPresupuestoId('17');

        self::assertNull($document);
    }
}
