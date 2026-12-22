<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextSolicitudes extends OracleDatabase
{
    
    public function existsByCursoCodnum(string $cursoCodnum): bool
    {
        $sql = 'SELECT 1 FROM uimpadm.vprext_solicitudes WHERE curso_codnum = :curso_codnum AND ROWNUM = 1';
        $this->query->prepare($sql);
        $this->query->bindParam(':curso_codnum', $cursoCodnum);
        return $this->query->execute()->fetchObject() !== null;
    }

    public function findByCodnum(string $codnum): ?object
    {
        $sql = "SELECT sol.* FROM uimpadm.vprext_solicitudes sol WHERE sol.codnum = :codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    public function assignCurso(string $solicitudCodnum, ?string $cursoCodnum): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizarsol_curso_codnum(:p_codnum, :p_curso_codnum); END;';
        $inputParams = [
            [':p_codnum', $solicitudCodnum, 50],
            [':p_curso_codnum', $cursoCodnum, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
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
