<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Backoffice\Domain\Entity\Solicitud\SolicitudPreferencias;

class PrextSolicitudesPreferencias extends OracleDatabase
{    

    public function findall(): array
    {
        $sql = "SELECT pref.* FROM uimpadm.vprext_solicitudes_preferencias pref WHERE pref.id_estado IS NOT NULL ORDER BY pref.id_estado";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findOneBySolCodnum(string $codnum): ?object
    {
        $sql = "SELECT pref.* FROM uimpadm.vprext_solicitudes_preferencias pref WHERE pref.sol_codnum = :sol_codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':sol_codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    public function findOneByIdEstado(string $idEstado): ?object
    {
        $sql = "SELECT pref.* FROM uimpadm.vprext_solicitudes_preferencias pref WHERE pref.id_estado = :id_estado";
        $this->query->prepare($sql);
        $this->query->bindParam(':id_estado', $idEstado);
        return $this->query->execute()->fetchObject();
    }

    public function update(SolicitudPreferencias $update): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_preferencias(
            :p_sol_codnum,
            :p_id_estado,
            :p_observaciones,
            :p_motivos_denegacion
        ); END;';

        $inputParams = [
            [':p_sol_codnum', $update->getSolCodnum(), 50],
            [':p_id_estado', $update->getIdEstado(), 10],
            [':p_observaciones', $update->getObservaciones(), 4000],
            [':p_motivos_denegacion', $update->getMotivosDenegacion(), 500],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }
}
