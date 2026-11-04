<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextSolicitudesCursos extends OracleDatabase
{
    
    /**
     * Busca solicitudes que no esten en estado borrador
     * @param string $tipodoc
     * @param string $numdoc
     * @return array
     */
    public function findByNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes_cursos WHERE numero_documento = :numdoc AND tipo_documento_codigo = :tipodoc AND estado_preferencia_id != 'B' ORDER BY solicitud_codnum DESC FETCH FIRST 50 ROWS ONLY";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        return $this->query->execute()->fetchObjectAll();
    }

}
