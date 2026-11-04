<?php

namespace Backoffice\Application\Abstractions\Document;

use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;

interface PresupuestoDocumentStorageInterface
{
    public function store(string $solicitudId, GeneratedDocument $document): PresupuestoPdf;
    public function read(string $path): string;
    public function delete(string $path): void;
}
