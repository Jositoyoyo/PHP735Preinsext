<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextSolicitudesDocumentacion extends OracleDatabase
{
    /**
     * buscar una documentacion codnum de solicitud
     * @param string $solCodnum
     * @return array
     */
    public function findDocumentacionBySolCodnum(string $solCodnum): array
    {
        $this->query->prepare("SELECT
                                doc.falta,
                                doc.sol_codnum,
                                doc.file_name,
                                doc.file_type,
                                doc.final_name,
                                doc.upload_dir,
                                doc.full_path,
                                doc.doc_codnum,
                                doc.codalf,
                                doc.allowed_types,
                                doc.cfg_file_maxsize,
                                doc.tipoes,
                                doc.tipoen,
                                doc.desces,
                                doc.descen,
                                doc.flgobliga,
                                doc.flgactivo,
                                doc.flgvisible,
                                doc.orden
                            FROM
                                uimpadm.vprext_solicitudes_documentacion doc
                            WHERE
                                doc.sol_codnum = :sol_codnum");
        $this->query->bindParam('sol_codnum', $solCodnum);
        return $this->query->execute()->fetchObjectAll();
    }

    /**
     * buscar una documentacion por codnum de solicitud y codnum de documento
     * @param string $solCodnum
     * @param string $docCodnum
     * @return object|null
     */
    public function findOneDocumentacionBySolCodnumAndDocCodnum(string $solCodnum, string $docCodnum): ?object
    {
        $this->query->prepare("SELECT
                                doc.falta,
                                doc.sol_codnum,
                                doc.file_name,
                                doc.file_type,
                                doc.final_name,
                                doc.upload_dir,
                                doc.full_path,
                                doc.doc_codnum,
                                doc.codalf,
                                doc.allowed_types,
                                doc.cfg_file_maxsize,
                                doc.tipoes,
                                doc.tipoen,
                                doc.desces,
                                doc.descen,
                                doc.flgobliga,
                                doc.flgactivo,
                                doc.flgvisible,
                                doc.orden
                            FROM
                                uimpadm.vprext_solicitudes_documentacion doc
                            WHERE
                                doc.sol_codnum = :sol_codnum
                                AND doc.doc_codnum = :doc_codnum");
        $this->query->bindParam('sol_codnum', $solCodnum);
        $this->query->bindParam('doc_codnum', $docCodnum);
        return $this->query->execute()->fetchObject();
    }

    /**
     * buscar una documentacion por codnum de solicitud y codalf de documento
     * @param string $solCodnum
     * @param string $codalf
     * @return object|null
     */
    public function findOneDocumentacionBySolCodnumAndCodalf(string $solCodnum, string $codalf): ?object
    {
        $this->query->prepare("SELECT
                                doc.falta,
                                doc.sol_codnum,
                                doc.file_name,
                                doc.file_type,
                                doc.final_name,
                                doc.upload_dir,
                                doc.full_path,
                                doc.doc_codnum,
                                doc.codalf,
                                doc.allowed_types,
                                doc.cfg_file_maxsize,
                                doc.tipoes,
                                doc.tipoen,
                                doc.desces,
                                doc.descen,
                                doc.flgobliga,
                                doc.flgactivo,
                                doc.flgvisible,
                                doc.orden
                            FROM
                                uimpadm.vprext_solicitudes_documentacion doc
                            WHERE
                                doc.sol_codnum = :sol_codnum
                                AND doc.codalf = :codalf");
        $this->query->bindParam('sol_codnum', $solCodnum);
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }


    /**
     * buscar una documentacion por su codnum
     * @param string $codnum
     * @return object|null
     */
    public function findOneDocumentacionByCodnum(string $codnum): ?object
    {
        $this->query->prepare("SELECT
                                doc.falta,
                                doc.sol_codnum,
                                doc.file_name,
                                doc.file_type,
                                doc.final_name,
                                doc.upload_dir,
                                doc.full_path,
                                doc.codnum doc_codnum,
                                doc.codalf,
                                doc.allowed_types,
                                doc.cfg_file_maxsize,
                                doc.tipoes,
                                doc.tipoen,
                                doc.desces,
                                doc.descen,
                                doc.flgobliga,
                                doc.flgactivo,
                                doc.flgvisible,
                                doc.orden
                            FROM
                                uimpadm.vprext_solicitudes_documentacion doc
                            WHERE
                                doc.codnum = :codnum");
        $this->query->bindParam('codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }

    /**
     * buscar una documentacion por su codnum y codnum de solicitud
     * @param string $codalf
     * @param string $solCodnum
     * @return object|null
     */
    public function findOneDocumentacionByCodalfAndSolCodnum(string $codalf, string $solCodnum): ?object
    {
        $this->query->prepare("SELECT
                                doc.falta,
                                doc.sol_codnum,
                                doc.file_name,
                                doc.file_type,
                                doc.final_name,
                                doc.upload_dir,
                                doc.full_path,
                                doc.doc_codnum,
                                doc.codalf,
                                doc.allowed_types,
                                doc.cfg_file_maxsize,
                                doc.tipoes,
                                doc.tipoen,
                                doc.desces,
                                doc.descen,
                                doc.flgobliga,
                                doc.flgactivo,
                                doc.flgvisible,
                                doc.orden
                            FROM
                                uimpadm.vprext_solicitudes_documentacion doc
                            WHERE
                                doc.sol_codnum = :sol_codnum
                                AND doc.codalf = :codalf");
        $this->query->bindParam('sol_codnum', $solCodnum);
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }
}
