<?php

namespace Preinsext\Domain\Repository;

use Preinsext\Domain\Entity\Documentacion;

interface DocumentacionRepositoryInterface
{
    public function findOneDocumentacionByCodalf(string $codalf): ?Documentacion;
}
