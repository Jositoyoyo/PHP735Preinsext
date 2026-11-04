<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\ReadModel\SolicitudReadModel;
use Preinsext\Application\Abstractions\Repository\SolicitudDetailRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudReadModelMapper;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDetalles;

class OracleSolicitudDetailRepository implements SolicitudDetailRepositoryInterface
{
    
    /** @var PrextSolicitudesDetalles */
    private $solicitudesDetalles;

    public function __construct(PrextSolicitudesDetalles $solicitudesDetalles)
    {
        $this->solicitudesDetalles = $solicitudesDetalles;
    }

    public function findOneByCodnum(string $codnum): ?SolicitudReadModel
    {
        return SolicitudReadModelMapper::mapRowToEntity(
            $this->solicitudesDetalles->findOneByCodnum($codnum)
        );
    }
}
