<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Solicitud;

use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use Backoffice\Domain\Entity\Solicitud\Solicitud;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudes;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudMapper;
 
class OracleSolicitudRepository implements SolicitudRepositoryInterface
{
    
    /** @var PrextSolicitudes */
    private $solicitudes;

    public function __construct(PrextSolicitudes $solicitudes)
    {
        $this->solicitudes = $solicitudes;
    }

    public function findByCodnum(string $codnum): ?Solicitud
    {
        return SolicitudMapper::mapRowToEntity($this->solicitudes->findByCodnum($codnum));
    }

    public function existsByCursoCodnum(string $cursoCodnum): bool
    {
        return $this->solicitudes->existsByCursoCodnum($cursoCodnum);
    }

    public function assignCurso(string $codnum, ?string $cursoCodnum): void
    {
        $this->solicitudes->assignCurso($codnum, $cursoCodnum);
    }

    public function delete(string $codnum): void
    {
        $this->solicitudes->delete($codnum);
    }
}
