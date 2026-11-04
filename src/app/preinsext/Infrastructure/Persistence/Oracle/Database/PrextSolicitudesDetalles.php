<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextSolicitudesDetalles extends OracleDatabase
{

    public function findOneByCodnum(string $codnum): ?object
    {
        $sql = "SELECT sol.* FROM uimpadm.vprext_solicitudes_detalles sol WHERE sol.codnum = :codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }
    
}
