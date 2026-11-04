<?php

namespace Tests\Backoffice\Unit\Application\Support\Presupuesto;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoDocumentRepositoryInterface;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;

class InMemoryDocumentRepository implements PresupuestoDocumentRepositoryInterface
{
    public function save(
        string $presupuestoId,
        string $version,
        PresupuestoPdf $document,
        \DateTimeInterface $now
    ): void {
    }

    public function findByPresupuestoId(string $presupuestoId): ?PresupuestoPdf
    {
        return PresupuestoPdf::reconstitute(
            '1',
            $presupuestoId,
            '1',
            'quote.pdf',
            '/private/quote.pdf',
            'application/pdf',
            1024,
            str_repeat('a', 64),
            new \DateTimeImmutable('2026-08-07 10:30:00')
        );
    }

    public function delete(string $id): void
    {
    }
}
