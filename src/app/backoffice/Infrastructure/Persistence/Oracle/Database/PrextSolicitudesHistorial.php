<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Backoffice\Domain\Entity\Solicitud\SolicitudHistorial;

class PrextSolicitudesHistorial extends OracleDatabase
{

    public function findBySolicitud(string $solCodnum): array
    {
        $sql = '
            SELECT
                codnum,
                sol_codnum,
                estado_anterior,
                estado_nuevo,
                observaciones,
                usuario,
                falta AS fecha
            FROM uimpadm.vprext_solicitudes_historial
            WHERE sol_codnum = :sol_codnum
            ORDER BY falta DESC, codnum DESC
        ';

        $this->query->prepare($sql)
            ->bindParam(':sol_codnum', $solCodnum)
            ->execute();

        return $this->query->fetchObjectAll();
    }

    public function insert(SolicitudHistorial $entrada): int
    {
        $sql = '
            BEGIN
                uimpadm.pkg_preinsext.solicitudes_historial_insertar(
                    :p_sol_codnum,
                    :p_estado_anterior,
                    :p_estado_nuevo,
                    :p_observaciones,
                    :p_usuario,
                    :p_codnum
                );
            END;
        ';
        $inputParams = [];
        $inputParams[] = [':p_sol_codnum', $entrada->getSolCodnum(), 50];
        $inputParams[] = [':p_estado_anterior', $entrada->getEstadoAnterior(), 50];
        $inputParams[] = [':p_estado_nuevo', $entrada->getEstadoNuevo(), 50];
        $inputParams[] = [':p_observaciones', $entrada->getObservaciones(), 4000];
        $inputParams[] = [':p_usuario', $entrada->getUsuario(), 50];

        $outputParams = [];
        $outputParams[] = [':p_codnum', 50];

        $result = $this->query->callProcedure($sql, $inputParams, $outputParams);
        return (int) ($result[':p_codnum'] ?? 0);
    }  
}
