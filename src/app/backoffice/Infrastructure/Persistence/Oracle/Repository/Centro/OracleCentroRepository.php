<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Centro;

use Backoffice\Domain\Repository\Centro\CentroRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Centro\CentroMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextCentros;

class OracleCentroRepository implements CentroRepositoryInterface
{
    /** @var PrextCentros */
    private $centros;

    public function __construct(PrextCentros $centros)
    {
        $this->centros = $centros;
    }

    public function findAll(): array
    {
        return CentroMapper::mapRowsToEntity($this->centros->findAll());
    }
}
