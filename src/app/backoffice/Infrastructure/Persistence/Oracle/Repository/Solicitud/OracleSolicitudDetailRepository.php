<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudDetailMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDetalles;

class OracleSolicitudDetailRepository implements SolicitudDetailRepositoryInterface
{
    
    /** @var PrextSolicitudesDetalles */
    private $solicitudesDetalles;

    public function __construct(PrextSolicitudesDetalles $solicitudesDetalles)
    {
        $this->solicitudesDetalles = $solicitudesDetalles;
    }

    public function findByCodnum(string $codnum): ?SolicitudDetailReadModel
    {
        return SolicitudDetailMapper::mapRowToEntity(
            $this->solicitudesDetalles->findByCodnum($codnum)
        );
    }
}
