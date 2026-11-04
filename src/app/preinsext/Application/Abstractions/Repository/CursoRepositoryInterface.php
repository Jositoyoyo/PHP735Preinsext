<?php

namespace Preinsext\Application\Abstractions\Repository;

use Preinsext\Application\ReadModel\CursoReadModel;

interface CursoRepositoryInterface
{
    public function findByAnyAnyacaTipoCodalf(string $any_anyaca, string $tipo_codalf = '51'): array;

    public function findOneByCodnum(string $codnum): ?CursoReadModel;
}
