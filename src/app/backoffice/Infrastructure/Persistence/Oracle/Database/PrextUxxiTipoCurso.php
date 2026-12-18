<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextUxxiTipoCurso extends OracleDatabase
{
    public function findAll(): array
    {
        $this->query->prepare('SELECT tipcur.codalf, tipcur.nomid1, tipcur.nomid3 FROM uimpadm.vprext_uxxi_tipocurso tipcur ORDER BY tipcur.nomid1, tipcur.codalf');
        return $this->query->execute()->fetchObjectAll();
    }
}
