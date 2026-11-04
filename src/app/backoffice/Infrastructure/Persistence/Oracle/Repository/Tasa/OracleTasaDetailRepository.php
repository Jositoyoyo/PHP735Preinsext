<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa;

use Backoffice\Application\ReadModel\Tasa\TasaDetailReadModel;
use Backoffice\Application\Abstractions\Persistence\Tasa\TasaDetailRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\TasaDetailMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasas;

class OracleTasaDetailRepository implements TasaDetailRepositoryInterface
{
    /** @var PrextTasas */ 
    private $database;
    
    public function __construct(PrextTasas $database)
    {
        $this->database = $database;
    }
    public function findById(string $id): ?TasaDetailReadModel
    {
        return TasaDetailMapper::mapRow($this->database->findById($id));
    }
}
