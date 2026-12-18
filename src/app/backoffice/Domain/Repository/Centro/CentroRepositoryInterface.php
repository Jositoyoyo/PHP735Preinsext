<?php

namespace Backoffice\Domain\Repository\Centro;

use Backoffice\Domain\Entity\Centro\Centro;

interface CentroRepositoryInterface
{
    /** @return Centro[] */
    public function findAll(): array;
}
