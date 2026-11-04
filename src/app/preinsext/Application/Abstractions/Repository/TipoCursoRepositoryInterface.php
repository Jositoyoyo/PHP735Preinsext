<?php

namespace Preinsext\Application\Abstractions\Repository;

use Preinsext\Application\ReadModel\TipoCursoReadModel;

interface TipoCursoRepositoryInterface
{
    public function findAll(): array;

    public function findActive(): array;

    public function findOneByCodNum(string $codnum): ?TipoCursoReadModel;
}
