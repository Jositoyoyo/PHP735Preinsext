<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\Tasa;

use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Tasa\TasaMapper;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextTasas;

class OracleTasaRepository implements TasaRepositoryInterface
{
    /** @var PrextTasas */ 
    private $database;

    public function __construct(PrextTasas $database)
    {
        $this->database = $database;
    }

    public function findById(string $id): ?Tasa
    {
        return TasaMapper::mapRow($this->database->findById($id));
    }

    public function findByUxxiId(string $uxxiId): ?Tasa
    {
        return TasaMapper::mapRow($this->database->findByUxxiId($uxxiId));
    }

    public function save(Tasa $tasa): void
    {
        $tasa->getId() === null
            ? $this->database->insert($tasa)
            : $this->database->update($tasa);
    }
    
    public function remove(string $id): void
    {
        $this->database->delete($id);
    }
}
