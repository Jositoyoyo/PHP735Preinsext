<?php

namespace Backoffice\Application\Abstractions\Persistence\Solicitud;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;

interface SolicitudListRepositoryInterface
{
    public function findByFilter(SolicitudListCriteria $criteria): array;
    public function countByFilter(SolicitudListCriteria $filter): int;
}
