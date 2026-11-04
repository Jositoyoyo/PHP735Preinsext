<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextSolicitudes extends OracleDatabase
{

    public function findByCodnum(string $codnum): ?object
    {
        $sql = "SELECT sol.* FROM uimpadm.vprext_solicitudes sol WHERE sol.codnum = :codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    public function assignCurso(string $codnum, string $cursoCodalf): void
    {
        $sql = "UPDATE uimpadm.prext_solicitudes SET curso_codalf = :curso_codalf WHERE codnum = :codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':curso_codalf', $cursoCodalf);
        $this->query->bindParam(':codnum', $codnum);
        $this->query->execute();
    }

    public function delete(string $codnum): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.borrar_solicitud(:p_codnum); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }
    
}
