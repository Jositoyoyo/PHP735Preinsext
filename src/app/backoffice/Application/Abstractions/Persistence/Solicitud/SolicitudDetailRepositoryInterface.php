<?php

namespace Backoffice\Application\Abstractions\Persistence\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;

interface SolicitudDetailRepositoryInterface
{
    public function findByCodnum(string $codnum): ?SolicitudDetailReadModel;
}
