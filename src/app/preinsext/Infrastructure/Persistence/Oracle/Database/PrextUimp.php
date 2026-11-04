<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;
use Base\Shared\Application\Abstractions\CurrentLangProviderInterface;

class PrextUimp extends OracleDatabase
{

     /** @var CurrentLangProviderInterface */
    private $langProvider;

    public function __construct(CurrentLangProviderInterface $langProvider)
    {
        $this->langProvider = $langProvider;
    }

    public function findAllTiposdoc(): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT tipodoc, desc{$lang} as descripcion FROM uimpadm.vprext_tiposdoc");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findTipodocByTipococ(string $tipodoc): ?object
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT tipodoc, desc{$lang} as descripcion FROM uimpadm.vprext_tiposdoc WHERE tipodoc = :tipodoc");
        $this->query->bindParam('tipodoc', $tipodoc);
        return $this->query->execute()->fetchObject();
    }

    public function findTiposDocumentoActivos(): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT tipodoc, desc{$lang} as descripcion FROM uimpadm.vprext_tiposdoc WHERE flg_activo = 'S'");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAllPaises(): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, nomb{$lang} as nombre FROM uimpadm.vprext_paises WHERE flg_activo = 'S' ORDER BY nomb{$lang} ASC");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findPaisesByCodalf(string $codalf): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, nomb{$lang} as nombre FROM uimpadm.vprext_paises WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAllNacionalidades(): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, naci{$lang} as nombre FROM uimpadm.vprext_paises WHERE flg_activo = 'S' ORDER BY naci{$lang} ASC");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findNacipnalidadesByCodalf(string $codalf): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, naci{$lang} as nombre FROM uimpadm.vprext_paises WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAllInformacionByCodalf(string $codalf): array
    {
        $lang = $this->langProvider->currentLang();
        $sql = "SELECT valor, val_desc{$lang} as descripcion FROM uimpadm.vprext_informacion WHERE codalf = :codalf AND activo = 'S' AND mostrar = 'S'";
        $this->query->prepare($sql);
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findInformacionByCodalf(string $codalf): ?object
    {
        $lang = $this->langProvider->currentLang();
        $sql = "SELECT valor, val_desc{$lang} as descripcion FROM uimpadm.vprext_informacion WHERE codalf = :codalf AND activo = 'S' AND mostrar = 'S'";
        $this->query->prepare($sql);
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }

    public function findAllAlojamiento(): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT tipo, desc{$lang} as descripcion FROM uimpadm.vprext_alojamientos");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAlojamientoByTipo(string $tipo): ?object
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT tipo, desc{$lang} as descripcion FROM uimpadm.vprext_alojamientos WHERE tipo = :tipo");
        $this->query->bindParam('tipo', $tipo);
        return $this->query->execute()->fetchObject();
    }

    public function findAllSexos(): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, desc{$lang} as descripcion FROM uimpadm.vprext_sexos");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findSexoByCodalf(string $codalf): ?object
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, desc{$lang} as descripcion FROM uimpadm.vprext_sexos WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }

    public function findAllMetodosPago(): array
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, desc{$lang} as descripcion FROM uimpadm.vprext_metodos_pago");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findMetodoPagoByCodalf(string $codalf): ?object
    {
        $lang = $this->langProvider->currentLang();
        $this->query->prepare("SELECT codalf, desc{$lang} as descripcion FROM uimpadm.vprext_metodos_pago WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }
        

}
