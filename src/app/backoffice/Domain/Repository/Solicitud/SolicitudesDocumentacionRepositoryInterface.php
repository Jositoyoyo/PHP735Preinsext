<?php

namespace Backoffice\Domain\Repository\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDocumentoItemReadModel;

interface SolicitudesDocumentacionRepositoryInterface
{
    /** @return SolicitudDocumentoItemReadModel[] */
    public function findBySolicitud(string $solCodnum): array;
    public function findBySolicitudAndDocumento(string $solCodnum, string $docCodnum): ?SolicitudDocumentoItemReadModel;
}
