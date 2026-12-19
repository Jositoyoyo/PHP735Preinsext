<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextTipocurso extends OracleDatabase
{
    /** @var CurrentLangProviderInterface */
    private $langProvider;

    public function __construct(CurrentLangProviderInterface $langProvider)
    {
        $this->langProvider = $langProvider;
    }

    public function findAll(): array
    {
        $lang = $this->langProvider->currentLang();

        $sql = "SELECT
                any_anyaca,
                activo,
                tipo_codalf,
                codnum,
                nom{$lang} nombre,
                desc{$lang} descripcion
            FROM
                uimpadm.vprext_tipocurso";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findActive(string $anyAnyaca): array
    {
        $lang = $this->langProvider->currentLang();

        $sql = "SELECT
                any_anyaca,
                activo,
                tipo_codalf,
                codnum,
                nom{$lang} nombre,
                desc{$lang} descripcion FROM uimpadm.vprext_tipocurso WHERE activo = 'S' AND any_anyaca = :any_anyaca";
        $this->query->prepare($sql);
        $this->query->bindParam(':any_anyaca', $anyAnyaca);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findOneByCodNum(string $codnum): ?object
    {
        $lang = $this->langProvider->currentLang();

        $sql = "SELECT
                any_anyaca,
                activo,
                tipo_codalf,
                codnum,
                nom{$lang} nombre,
                desc{$lang} descripcion FROM uimpadm.vprext_tipocurso WHERE codnum = :codnum";
        $this->query->prepare($sql);
        $this->query->bindParam('codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }
}
