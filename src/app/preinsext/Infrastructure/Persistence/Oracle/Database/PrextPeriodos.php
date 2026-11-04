<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextPeriodos extends OracleDatabase
{

    public function findLatest(): ?object
    {
        $sql = "SELECT * FROM (SELECT * FROM uimpadm.vprext_periodos ORDER BY codnum DESC ) WHERE ROWNUM = 1";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObject();
    }
    
}
