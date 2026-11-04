<?php

namespace Backoffice\Domain\Repository\Tasa;

use Backoffice\Domain\Entity\Tasa\Tasa;

interface TasaRepositoryInterface
{
    public function findById(string $id): ?Tasa;

    public function findByUxxiId(string $uxxiId): ?Tasa;

    public function save(Tasa $tasa): void;

    public function remove(string $id): void;
}
