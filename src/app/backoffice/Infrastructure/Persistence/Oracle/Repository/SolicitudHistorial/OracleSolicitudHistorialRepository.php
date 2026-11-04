<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\SolicitudHistorial;

use Backoffice\Domain\Repository\Solicitud\SolicitudHistorialRepositoryInterface;
use Backoffice\Domain\Entity\Solicitud\SolicitudHistorial;
use Backoffice\Infrastructure\Persistence\Mapper\SolicitudHistorial\SolicitudHistorialItemMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesHistorial;

class OracleSolicitudHistorialRepository implements SolicitudHistorialRepositoryInterface
{

    /** @var PrextSolicitudesHistorial */
    private $PrextSolicitudesHistorial;

    public function __construct(PrextSolicitudesHistorial $PrextSolicitudesHistorial)
    {
        $this->PrextSolicitudesHistorial = $PrextSolicitudesHistorial;
    }

    public function findBySolicitud(string $solCodnum): array
    {
        return SolicitudHistorialItemMapper::mapRowsToEntity(
            $this->PrextSolicitudesHistorial->findBySolicitud($solCodnum)
        );
    }

    public function insert(SolicitudHistorial $entrada): int
    {
        return $this->PrextSolicitudesHistorial->insert($entrada);
    }
    
}
