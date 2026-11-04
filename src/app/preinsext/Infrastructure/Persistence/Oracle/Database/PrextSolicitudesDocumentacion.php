<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Preinsext\Domain\Entity\Documentacion;

class PrextSolicitudesDocumentacion extends OracleDatabase
{


    /** @var CurrentLangProviderInterface */
    private $langProvider;

    public function __construct(CurrentLangProviderInterface $langProvider)
    {
        $this->langProvider = $langProvider;
    }

    /**
     * buscar una documentacion codnum de solicitud
     * @param string $solCodnum
     * @return array
     */
    public function findDocumentacionBySolCodnum(string $solCodnum): array
    {
        $lang = $this->langProvider->currentLang();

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
                                doc.tipo{$lang} as tipo,
                                doc.desc{$lang} as descripcion,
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
        $lang = $this->langProvider->currentLang();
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
                                doc.tipo{$lang} as tipo,
                                doc.desc{$lang} as descripcion,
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
        $lang = $this->langProvider->currentLang();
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
                                doc.tipo{$lang} as tipo,
                                doc.desc{$lang} as descripcion,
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
        $lang = $this->langProvider->currentLang();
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
                                doc.tipo{$lang} as tipo,
                                doc.desc{$lang} as descripcion,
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
        $lang = $this->langProvider->currentLang();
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
                                doc.tipo{$lang} as tipo,
                                doc.desc{$lang} as descripcion,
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
     * insertar un nuevo documento asociado a una solicitud
     * @param Documentacion $documentacion
     */
    public function insertarDocumentacion(Documentacion $documentacion): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.insertar_documentacion(
            :p_sol_codnum,
            :p_doc_codnum,
            :p_file_name,
            :p_file_type,
            :p_final_name,
            :p_upload_dir,
            :p_full_path
            ); END;';

        $inputParams = [
            [':p_sol_codnum', $documentacion->getSolCodnum(), 50],
            [':p_doc_codnum', $documentacion->getDocCodnum(), 50],
            [':p_file_name', $documentacion->getFileName(), 255],
            [':p_file_type', $documentacion->getFileType(), 100],
            [':p_final_name', $documentacion->getFinalName(), 255],
            [':p_upload_dir', $documentacion->getUploadDir(), 255],
            [':p_full_path', $documentacion->getFullPath(), 500],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    /**
     * actualizar un documento asociado a una solicitud
     * @param Documentacion $documentacion
     */
    public function actualizarDocumentacion(Documentacion $documentacion): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.actualizar_documentacion(
            :p_sol_codnum,
            :p_doc_codnum,
            :p_file_name,
            :p_file_type,
            :p_final_name,
            :p_upload_dir,
            :p_full_path
            ); END;';

        $inputParams = [
            [':p_sol_codnum', $documentacion->getSolCodnum(), 50],
            [':p_doc_codnum', $documentacion->getDocCodnum(), 50],
            [':p_file_name', $documentacion->getFileName(), 255],
            [':p_file_type', $documentacion->getFileType(), 100],
            [':p_final_name', $documentacion->getFinalName(), 255],
            [':p_upload_dir', $documentacion->getUploadDir(), 255],
            [':p_full_path', $documentacion->getFullPath(), 500],
        ];

        $this->query->callProcedure($sql, $inputParams);
    }

    /**
     * eliminar un documento asociado a una solicitud por su codnum
     * @param Documentacion $documentacion
     */
    public function borrarDocumentacion(Documentacion $documentacion): void
    {
        $sql = 'BEGIN uimpadm.pkg_preinsext.borrar_documentacion(:p_sol_codnum, :p_doc_codnum); END;';
        $inputParams = [
            [':p_sol_codnum', $documentacion->getSolCodnum(), 50],
            [':p_doc_codnum', $documentacion->getDocCodnum(), 50],
        ];
        $this->query->callProcedure($sql, $inputParams);
    }
}
