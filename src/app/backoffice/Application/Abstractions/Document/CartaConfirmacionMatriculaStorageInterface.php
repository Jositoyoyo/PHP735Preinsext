<?php

namespace Backoffice\Application\Abstractions\Document;

interface CartaConfirmacionMatriculaStorageInterface
{
    public function store(string $solicitudId, GeneratedDocument $document): string;
}
