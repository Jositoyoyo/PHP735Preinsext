<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextCentros extends OracleDatabase
{
    public function findAll(): array
    {
        $this->query->prepare('SELECT cen.codnum, cen.nomid1 FROM uimpadm.vprext_centros cen ORDER BY cen.nomid1, cen.codnum');
        return $this->query->execute()->fetchObjectAll();
    }
}
