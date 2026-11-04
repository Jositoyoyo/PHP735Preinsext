<?php

namespace Preinsext\Application\Abstractions\Repository;

interface AlojamientoRepositoryInterface
{
    public function findAll(): array;

    public function findOneByTipo(string $tipo): ?object;
}
