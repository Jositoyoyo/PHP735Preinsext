<?php

namespace Backoffice\Application\Abstractions\Persistence\Tasa;

use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;

interface TasaListRepositoryInterface
{
    public function findByCriteria(TasaListCriteria $criteria): array;
    public function countByCriteria(TasaListCriteria $criteria): int;
    public function findAllByCriteria(TasaListCriteria $criteria): array;
}
