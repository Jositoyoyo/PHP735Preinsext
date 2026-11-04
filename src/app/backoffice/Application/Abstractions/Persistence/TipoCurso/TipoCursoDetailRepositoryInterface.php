<?php

namespace Backoffice\Application\Abstractions\Persistence\TipoCurso;

use Backoffice\Application\ReadModel\TipoCurso\TipoCursoDetailReadModel;

interface TipoCursoDetailRepositoryInterface
{
    public function findByCodnum(string $codnum): ?TipoCursoDetailReadModel;
}
