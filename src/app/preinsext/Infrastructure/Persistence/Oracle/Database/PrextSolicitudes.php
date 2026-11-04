<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Preinsext\Domain\Entity\Solicitud;

class PrextSolicitudes extends OracleDatabase
{

    /**
     * Busca las solicitudes de un usuario por su tipo de documento y numero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return array
     */
    public function findByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        $sql = "SELECT sol.* FROM uimpadm.vprext_solicitudes sol WHERE sol.numdoc = :numdoc AND sol.tipodoc = :tipodoc";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        return $this->query->execute()->fetchObjectAll();
    }

    /**
     * Busca una solicitud por su codnum
     * @param string $codnum
     * @return object|null
     */
    public function findOneByCodnum(string $codnum): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes WHERE codnum = :codnum";
        $this->query->prepare($sql);
        $this->query->bindParam(':codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    /**
     * Busca una solicitud por su codnum y en estado borrador
     * @param string $codnum
     * @return object|null
     */
    public function findOneBorradorByCodnum(string $codnum): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes WHERE codnum = :codnum AND id_estado = 'B'";
        $this->query->prepare($sql);
        $this->query->bindParam(':codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    /**
     * Busca la ultima solicitud que no este en estado borrador de un usuario por su tipo de documento y numero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return object|null
     */
    public function findOneUltimaNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes WHERE numdoc = :numdoc AND tipodoc = :tipodoc AND id_estado != 'B' ORDER BY codnum DESC FETCH FIRST 1 ROWS ONLY";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        return $this->query->execute()->fetchObject();
    }

    /**
     * Busca solicitudes que no esten en estado borrador de un usuario por su tipo de documento y numero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return array
     */
    public function findNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes WHERE numdoc = :numdoc AND tipodoc = :tipodoc AND id_estado != 'B'";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        return $this->query->execute()->fetchObjectAll();
    }

    /**
     * busca solicitudes de un usuario por su tipo de documento, numero de documento y su id_estado
     * @param string $tipodoc
     * @param string $numdoc
     * @param string $id_estado
     * @return array
     */
    public function findByTipoDocNumIdEstado(string $tipodoc, string $numdoc, string $id_estado): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes WHERE numdoc = :numdoc AND tipodoc = :tipodoc AND id_estado = :id_estado";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        $this->query->bindParam(':id_estado', $id_estado);
        return $this->query->execute()->fetchObjectAll();
    }

    /**
     * Busca una solicitud en estado borrador por su tipo de documento y numero de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return object|null
     */
    public function findOneBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?object
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes WHERE numdoc = :numdoc AND tipodoc = :tipodoc AND id_estado = 'B'";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        return $this->query->execute()->fetchObject();
    }

    /**
     * Busca solicitudes en estado borrador por su tipo de documento y nuemro de documento
     * @param string $tipodoc
     * @param string $numdoc
     * @return array
     */
    public function findBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array
    {
        $sql = "SELECT * FROM uimpadm.vprext_solicitudes WHERE numdoc = :numdoc AND tipodoc = :tipodoc AND id_estado = 'B'";
        $this->query->prepare($sql);
        $this->query->bindParam(':tipodoc', $tipodoc);
        $this->query->bindParam(':numdoc', $numdoc);
        return $this->query->execute()->fetchObjectAll();
    }

    /**
     * Inserta una nueva solicitud en la base de datos
     * @param Solicitud $solicitud
     * @return string
     */
    public function nuevaSolicitud(Solicitud $solicitud): string
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.nueva_solicitud(:p_any_anyaca, :p_referencia, :p_tipodoc, :p_numdoc, :p_idioma_formulario, :p_codnum); END;';
        $inputParams = [
            [':p_any_anyaca', $solicitud->getAnyAnyaca(), 10],
            [':p_referencia', $solicitud->getReferencia(), 50],
            [':p_tipodoc', $solicitud->getTipodoc(), 50],
            [':p_numdoc', $solicitud->getNumdoc(), 50],
            [':p_idioma_formulario', $solicitud->getIdiomaFormulario(), 10],
        ];

        $outputParams = [
            [':p_codnum', null, 50, \PDO::PARAM_STR, \PDO::PARAM_INPUT_OUTPUT],
        ];

        $result = $this->query->callProcedure($sql, $inputParams, $outputParams);

        return $result[':p_codnum'] ?? '';
    }

    /**
     * Actualiza una solicitud existente en la base de datos
     * @param Solicitud $solicitud
     * @return void
     */
    public function actualizarSolicitud(Solicitud $solicitud): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_solicitud(
                :p_codnum,
                :p_tipo_codnum,
                :p_curso_codnum,
                :p_curso_codalf,
                :p_any_anyaca,
                :p_otra_fecha,
                :p_otra_fini,
                :p_otra_ffin,
                :aloj_check,
                :aloj_tipo,
                :aloj_fini,
                :aloj_ffin,
                :aloj_familia,
                :aloj_no_check,
                :p_nombre,
                :p_apellidos,
                :p_sexo,
                :p_datnacto,
                :p_pai_nacional,
                :p_ocupacion,
                :p_domdom,
                :p_pai_dom,
                :p_prvdom,
                :p_cpodom,
                :p_pre_telefono,
                :p_telefono,
                :p_pre_movil,
                :p_movil,
                :p_email,
                :p_nivel_espanol,
                :p_justi_estudio,
                :p_tiempo_estudio,
                :p_como_conoce,
                :p_metodo_pago
            ); END;';

        $inputParams = [
            [':p_codnum', $solicitud->getCodnum(), 50],
            [':p_tipo_codnum', $solicitud->getTipoCodnum(), 10],
            [':p_curso_codnum', $solicitud->getCursoCodnum(), 10],
            [':p_curso_codalf', $solicitud->getCursoCodalf(), 10],
            [':p_any_anyaca', $solicitud->getAnyAnyaca(), 10],
            [':p_otra_fecha', $solicitud->getOtraFecha(), 10],
            [':p_otra_fini', $solicitud->getOtraFiniFormatted(), 20],
            [':p_otra_ffin', $solicitud->getOtraFfinFormatted(), 20],
            [':aloj_check', $solicitud->getAlojCheck(), 10],
            [':aloj_tipo', $solicitud->getAlojTipo(), 10],
            [':aloj_fini', $solicitud->getAlojFiniFormatted(), 20],
            [':aloj_ffin', $solicitud->getAlojFfinFormatted(), 20],
            [':aloj_familia', $solicitud->getAlojFamilia(), 10],
            [':aloj_no_check', $solicitud->getAlojNoCheck(), 10],
            [':p_nombre', $solicitud->getNombre(), 255],
            [':p_apellidos', $solicitud->getApellidos(), 255],
            [':p_sexo', $solicitud->getSexo(), 10],
            [':p_datnacto', $solicitud->getDatnactoFormatted(), 20],
            [':p_pai_nacional', $solicitud->getPaiNacional(), 10],
            [':p_ocupacion', $solicitud->getOcupacion(), 255],
            [':p_domdom', $solicitud->getDomdom(), 500],
            [':p_pai_dom', $solicitud->getPaiDom(), 10],
            [':p_prvdom', $solicitud->getPrvdom(), 255],
            [':p_cpodom', $solicitud->getCpodom(), 20],
            [':p_pre_telefono', $solicitud->getPreTelefono(), 20],
            [':p_telefono', $solicitud->getTelefono(), 20],
            [':p_pre_movil', $solicitud->getPreMovil(), 20],
            [':p_movil', $solicitud->getMovil(), 20],
            [':p_email', $solicitud->getEmail(), 255],
            [':p_nivel_espanol', $solicitud->getNivelEspanol(), 10],
            [':p_justi_estudio', $solicitud->getJustiEstudio(), 500],
            [':p_tiempo_estudio', $solicitud->getTiempoEstudio(), 10],
            [':p_como_conoce', $solicitud->getComoConoce(), 255],
            [':p_metodo_pago', $solicitud->getMetodoPago(), 10],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    /**
     * Elimina una solicitud de la base de datos por su codnum
     * @param string $codnum
     * @return void
     */
    public function borrarSolicitud(string $codnum): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.borrar_solicitud(:p_codnum); END;';
        $inputParams = [
            [':p_codnum', $codnum, 50],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }


    /**
     * registra la solicitud en la base de datos, es decir, cambia su estado a registrada
     * @param Solicitud $solicitud
     * @return void
     */
    public function registrarSolicitud(Solicitud $solicitud): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.registrar_solicitud(
            :p_codnum,
            :p_acepto_condiciones,
            :p_consiento_imagen,
            :p_idioma_formulario
        ); END;';
        $inputParams = [
            [':p_codnum', $solicitud->getCodnum(), 50],
            [':p_acepto_condiciones', $solicitud->getAceptoCondiciones(), 10],
            [':p_consiento_imagen', $solicitud->getConsientoImagen(), 10],
            [':p_idioma_formulario', $solicitud->getIdiomaFormulario(), 10],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }
}
