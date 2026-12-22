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
        $sql = "SELECT solicitud.*, tipo.tipo_codalf AS tipo_curso_codalf
                FROM uimpadm.vprext_solicitudes_cursos solicitud
                LEFT JOIN uimpadm.vprext_tipocurso tipo ON tipo.codnum = solicitud.tipo_curso_codnum
                WHERE solicitud.numero_documento = :numdoc
                    AND solicitud.tipo_documento_codigo = :tipodoc
                    AND solicitud.estado_preferencia_id != 'B'
                ORDER BY solicitud.solicitud_codnum DESC FETCH FIRST 50 ROWS ONLY";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        return $this->query->execute()->fetchObjectAll();
    }

}
