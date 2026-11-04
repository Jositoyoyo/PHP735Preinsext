<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextInformacionAdicional extends OracleDatabase
{
    public function findByCodalf(string $codalf): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_informacion_adicional WHERE codalf = :codalf AND activo = 'S' AND mostrar = 'S'";
        $this->query->prepare($sql);
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObjectAll();
    }
}