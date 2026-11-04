<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextDocumentacion extends OracleDatabase
{

    /** @var CurrentLangProviderInterface */
    private $langProvider;

    public function __construct(CurrentLangProviderInterface $langProvider)
    {
        $this->langProvider = $langProvider;
    }

    public function findOneDocumentacionByCodalf(string $codalf): ?object
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT
                                null as falta,
                                null as sol_codnum,
                                null as file_name,
                                null as file_type,
                                null as file_name,
                                null as final_name,
                                null as upload_dir,
                                null as full_path,
                                doc.codnum doc_codnum,
                                doc.codalf,
                                doc.allowed_types,
                                doc.cfg_file_maxsize,
                                doc.tipo{$lang} as tipo,
                                doc.desc{$lang} as descripcion,
                                doc.allowed_types,
                                doc.cfg_file_maxsize,
                                doc.flgobliga,
                                doc.flgactivo,
                                doc.flgvisible,
                                doc.orden
                            FROM
                                uimpadm.vprext_documentacion doc
                            WHERE
                                doc.codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }

}