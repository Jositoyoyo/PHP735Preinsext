<?php

namespace Backoffice\Domain\Repository\Solicitud;

use Backoffice\Domain\Entity\Solicitud\SolicitudHistorial;
use Backoffice\Application\ReadModel\Solicitud\SolicitudHistorialItemReadModel;
 
interface SolicitudHistorialRepositoryInterface
{
    /**
     * @return SolicitudHistorialItemReadModel[]
     */
    public function findBySolicitud(string $solCodnum): array;
    public function insert(SolicitudHistorial $entrada): int;
}
