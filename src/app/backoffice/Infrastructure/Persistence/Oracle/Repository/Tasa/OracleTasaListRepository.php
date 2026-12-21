<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa;

use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use Backoffice\Application\Abstractions\Persistence\Tasa\TasaListRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\TasaListItemMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasas;

class OracleTasaListRepository implements TasaListRepositoryInterface
{

    /** @var PrextTasas */ 
    private $database;

    public function __construct(PrextTasas $database)
    {
        $this->database = $database;
    }

    public function findByCriteria(TasaListCriteria $criteria): array
    {
        return TasaListItemMapper::mapRows($this->database->findByCriteria($criteria));
    }

    public function countByCriteria(TasaListCriteria $criteria): int
    {
        return $this->database->countByCriteria($criteria);
    }

    public function findAllByCriteria(TasaListCriteria $criteria): array
    {
        return TasaListItemMapper::mapRows($this->database->findAllByCriteria($criteria));
    }
    
}
