<?php

namespace Tests\Backoffice\Unit\Domain\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use PHPUnit\Framework\TestCase;

class PresupuestoPdfTest extends TestCase
{
    public function testCreatesPdfBeforePersistence(): void
    {
        $pdf = PresupuestoPdf::create(
            'presupuesto.pdf',
            '/private/presupuesto.pdf',
            'application/pdf',
            1024,
            str_repeat('a', 64)
        );

        self::assertSame('presupuesto.pdf', $pdf->getFilename());
        self::assertSame('/private/presupuesto.pdf', $pdf->getPath());
        self::assertSame('application/pdf', $pdf->getMimeType());
        self::assertSame(1024, $pdf->getSize());
        self::assertSame(str_repeat('a', 64), $pdf->getSha256());
    }

    public function testReconstitutesPersistedPdf(): void
    {
        $createdAt = new \DateTimeImmutable('2026-08-07 10:30:00');
        $pdf = PresupuestoPdf::reconstitute(
            '41',
            '17',
            '3',
            'presupuesto.pdf',
            '/private/presupuesto.pdf',
            'application/pdf',
            1024,
            str_repeat('a', 64),
            $createdAt
        );

        self::assertSame('41', $pdf->getId());
        self::assertSame('17', $pdf->getPresupuestoId());
        self::assertSame('3', $pdf->getVersion());
        self::assertSame($createdAt, $pdf->getFechaCreacion());
    }
}
