<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\Abstractions\Repository\SolicitudCursoRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudListReadModelMapper;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesCursos;

class OracleSolicitudCursoRepository implements SolicitudCursoRepositoryInterface
{
    /** @var PrextSolicitudesCursos */
    private $solicitudesCursos;

    public function __construct(PrextSolicitudesCursos $solicitudesCursos)
    {
        $this->solicitudesCursos = $solicitudesCursos;
    }

    public function findByNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        return SolicitudListReadModelMapper::mapRowsToEntity(
            $this->solicitudesCursos->findByNoBorradorByTipoDocNumDoc($tipodoc, $numdoc)
        );
    }
}
