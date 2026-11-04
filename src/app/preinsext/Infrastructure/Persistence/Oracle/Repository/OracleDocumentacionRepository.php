<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextDocumentacion;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudDocumentacionMapper;

class OracleDocumentacionRepository implements DocumentacionRepositoryInterface
{

    /** @var PrextDocumentacion */
    private $repository;
    
    public function __construct(PrextDocumentacion $repository)
    {
        $this->repository = $repository;
    }

    public function findOneDocumentacionByCodalf(string $codalf): ?Documentacion
    {
        return SolicitudDocumentacionMapper::mapRowToEntity(
            $this->repository->findOneDocumentacionByCodalf($codalf)
        );
    }

}
