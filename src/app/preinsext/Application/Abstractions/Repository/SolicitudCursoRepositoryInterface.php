<?php

namespace Preinsext\Application\Abstractions\Repository;

interface SolicitudCursoRepositoryInterface
{
    public function findByNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array;
}
