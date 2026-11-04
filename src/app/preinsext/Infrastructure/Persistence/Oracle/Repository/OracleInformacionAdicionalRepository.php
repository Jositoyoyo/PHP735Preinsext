<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\Abstractions\Repository\InformacionAdicionalRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextInformacionAdicional;

class OracleInformacionAdicionalRepository implements InformacionAdicionalRepositoryInterface
{
    /** @var PrextInformacionAdicional */
    private $repository;

    public function __construct(PrextInformacionAdicional $repository)
    {
        $this->repository = $repository;
    }

    public function findByCodalf(string $codalf): array
    {
        return $this->repository->findByCodalf($codalf);
    }
}
