<?php

namespace Preinsext\Application\Abstractions\Repository;

interface InformacionAdicionalRepositoryInterface
{
    public function findByCodalf(string $codalf): array;
}
