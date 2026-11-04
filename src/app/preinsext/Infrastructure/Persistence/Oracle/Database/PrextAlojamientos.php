<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;
use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextAlojamientos extends OracleDatabase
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
        $sql = "SELECT tipo, desc{$lang} AS descripcion FROM uimpadm.vprext_alojamientos WHERE activo = 'S'";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findOneByTipo(string $tipo): ?object
    {
        $lang = $this->langProvider->currentLang();
        $sql = "SELECT tipo, desc{$lang} AS descripcion FROM uimpadm.vprext_alojamientos WHERE tipo = :tipo";
        $this->query->prepare($sql);
        $this->query->bindParam('tipo', $tipo);
        return $this->query->execute()->fetchObject();
    }

}
