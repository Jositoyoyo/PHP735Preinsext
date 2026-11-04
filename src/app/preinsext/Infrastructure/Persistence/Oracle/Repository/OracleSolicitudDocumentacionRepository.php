<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Repository\SolicitudesDocumentacionRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudDocumentacionMapper;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextSolicitudesDocumentacion;

class OracleSolicitudDocumentacionRepository implements SolicitudesDocumentacionRepositoryInterface
{
    
    /** @var PrextSolicitudesDocumentacion */
    private $repository;

    public function __construct(PrextSolicitudesDocumentacion $repository)
    {
        $this->repository = $repository;
    }

    public function findBySolicitud(int $solCodnum): array
    {
        return SolicitudDocumentacionMapper::mapRowsToEntity(
            $this->repository->findDocumentacionBySolCodnum((string) $solCodnum)
        );
    }

    public function findBySolicitudAndDocumento(string $solCodnum, string $docCodnum): ?Documentacion
    {
        return SolicitudDocumentacionMapper::mapRowToEntity(
            $this->repository->findOneDocumentacionBySolCodnumAndDocCodnum($solCodnum, $docCodnum)
        );
    }

    public function findOneDocumentacionByCodnumAndSolCodnum(string $codnum, string $solCodnum): ?Documentacion
    {
        return SolicitudDocumentacionMapper::mapRowToEntity(
            $this->repository->findOneDocumentacionByCodalfAndSolCodnum($codnum, $solCodnum)
        );
    }

    public function findOneDocumentacionBySolCodnumAndCodalf(string $solCodnum, string $codalf): ?Documentacion
    {
        return SolicitudDocumentacionMapper::mapRowToEntity(
            $this->repository->findOneDocumentacionBySolCodnumAndCodalf($solCodnum, $codalf)
        );
    }

    public function insertarDocumentacion(Documentacion $documentacion): void
    {
        $this->repository->insertarDocumentacion($documentacion);
    }

    public function actualizarDocumentacion(Documentacion $documentacion): void
    {
        $this->repository->actualizarDocumentacion($documentacion);
    }

    public function borrarDocumentacion(Documentacion $documentacion): void
    {
        $this->repository->borrarDocumentacion($documentacion);
    }
    
}
