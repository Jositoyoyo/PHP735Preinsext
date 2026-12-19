<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\Abstractions\Repository\AlojamientoRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextAlojamientos;

class OracleAlojamientoRepository implements AlojamientoRepositoryInterface
{
    /** @var PrextAlojamientos */
    private $repository;
    
    public function __construct(PrextAlojamientos $repository)
    {
        $this->repository = $repository;
    }

    public function findAll(): array
    {
        return $this->repository->findAll();
    }

    public function findOneByTipo(string $tipo): ?object
    {
        return $this->repository->findOneByTipo($tipo);
    }
    
}
