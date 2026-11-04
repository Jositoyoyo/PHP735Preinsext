<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Solicitud;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudListRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudListItemMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesCursos;

class OracleSolicitudListRepository implements SolicitudListRepositoryInterface
{

    /** @var PrextSolicitudesCursos */
    private $solicitudesCursos;

    public function __construct(PrextSolicitudesCursos $solicitudesCursos)
    {
        $this->solicitudesCursos = $solicitudesCursos;
    }

    public function findByFilter(SolicitudListCriteria $filter): array
    {
        return SolicitudListItemMapper::mapRowsToEntity(
            $this->solicitudesCursos->findByFilter($filter)
        );
    }

    public function countByFilter(SolicitudListCriteria $filter): int
    {
        return $this->solicitudesCursos->countByFilter($filter);
    }
}
