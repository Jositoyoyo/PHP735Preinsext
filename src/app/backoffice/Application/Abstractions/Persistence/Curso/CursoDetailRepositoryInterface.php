<?php

namespace Backoffice\Application\Abstractions\Persistence\Curso;

use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;

interface CursoDetailRepositoryInterface
{
    public function findByCodnum(string $codnum): ?CursoDetailReadModel;
}
