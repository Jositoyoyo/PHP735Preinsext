<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\SolicitudPreferencias;

use Backoffice\Domain\Entity\Solicitud\SolicitudPreferencias;
use Backoffice\Domain\Repository\Solicitud\SolicitudPreferenciasRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\SolicitudPreferencias\SolicitudPreferenciasMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesPreferencias;

class OracleSolicitudPreferenciaRepository implements SolicitudPreferenciasRepositoryInterface
{
    
    /** @var PrextSolicitudesPreferencias */
    private $preferencias;

    public function __construct(PrextSolicitudesPreferencias $preferencias)
    {
        $this->preferencias = $preferencias;
    }

    public function findOneBySolCodnum(string $codnum): ?SolicitudPreferencias
    {
        return SolicitudPreferenciasMapper::mapRowToEntity(
            $this->preferencias->findOneBySolCodnum($codnum)
        );
    }

    public function findOneByIdEstado(string $codnum): ?SolicitudPreferencias
    {
        return SolicitudPreferenciasMapper::mapRowToEntity(
            $this->preferencias->findOneByIdEstado($codnum)
        );
    }

    public function update(SolicitudPreferencias $update): void
    {
        $this->preferencias->update($update);
    }
}
