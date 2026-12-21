<?php

namespace Preinsext\Application\Abstractions\Repository;

use Preinsext\Application\ReadModel\TipoCursoReadModel;

interface TipoCursoRepositoryInterface
{
    public function findAll(): array;
    public function findActive(string $anyAnyaca): array;
    public function findOneByCodNum(string $codnum): ?TipoCursoReadModel;
    public function findActiveByAnyoAndTipo(string $anyAnyaca, string $tipoCodalf): ?TipoCursoReadModel;

}
