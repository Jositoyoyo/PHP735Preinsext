<?php

namespace Preinsext\Application\Abstractions\Repository;

use Preinsext\Application\ReadModel\SolicitudReadModel;

interface SolicitudDetailRepositoryInterface
{
    public function findOneByCodnum(string $codnum): ?SolicitudReadModel;
}