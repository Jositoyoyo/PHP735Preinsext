<?php

namespace Backoffice\Application\Abstractions\Persistence\Tasa;

use Backoffice\Application\ReadModel\Tasa\TasaDetailReadModel;

interface TasaDetailRepositoryInterface
{
    public function findById(string $id): ?TasaDetailReadModel;
}
