<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\SolicitudDocumentacion;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDocumentoItemReadModel;
use Backoffice\Domain\Repository\Solicitud\SolicitudesDocumentacionRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\SolicitudDocumentacion\SolicitudDocumentacionMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDocumentacion;

class OracleSolicitudDocumentacionRepository implements SolicitudesDocumentacionRepositoryInterface
{
    
    /** @var PrextSolicitudesDocumentacion */
    private $documentacion;

    public function __construct(PrextSolicitudesDocumentacion $documentacion)
    {
        $this->documentacion = $documentacion;
    }

    public function findBySolicitud(string $solCodnum): array
    {
        return SolicitudDocumentacionMapper::mapRowsToEntity(
            $this->documentacion->findDocumentacionBySolCodnum((string) $solCodnum)
        );
    }

    public function findBySolicitudAndDocumento(string $solCodnum, string $docCodnum): ?SolicitudDocumentoItemReadModel
    {
        return SolicitudDocumentacionMapper::mapRowToEntity(
            $this->documentacion->findOneDocumentacionBySolCodnumAndDocCodnum($solCodnum, $docCodnum)
        );
    }
}
