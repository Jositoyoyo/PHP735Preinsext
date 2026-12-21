<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextPeriodos extends OracleDatabase
{

    public function findOpen(): ?object
    {
        $sql = "SELECT per.* FROM uimpadm.vprext_periodos per where per.flgabierto = 'S' order by codnum desc";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObject();
    }
    
}
