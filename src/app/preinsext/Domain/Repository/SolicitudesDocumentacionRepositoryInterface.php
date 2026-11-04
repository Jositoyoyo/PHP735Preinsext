<?php

namespace Preinsext\Domain\Repository;

use Preinsext\Domain\Entity\Documentacion;

interface SolicitudesDocumentacionRepositoryInterface
{
    /** @return Documentacion[] */
    public function findBySolicitud(int $solCodnum): array;
    public function findBySolicitudAndDocumento(string $solCodnum, string $docCodnum): ?Documentacion;
    public function findOneDocumentacionByCodnumAndSolCodnum(string $codnum, string $solCodnum): ?Documentacion;
    public function findOneDocumentacionBySolCodnumAndCodalf(string $solCodnum, string $codalf): ?Documentacion;
    public function insertarDocumentacion(Documentacion $documentacion): void;
    public function actualizarDocumentacion(Documentacion $documentacion): void;
    public function borrarDocumentacion(Documentacion $documentacion): void;
}
