<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Database;

use Base\Shared\Infrastructure\Persistence\Oracle\OracleDatabase;

class PrextUimp extends OracleDatabase
{
    public function findAllTiposdoc(): array
    {
        $this->query->prepare("SELECT tipodoc, desces as descripcion FROM uimpadm.vprext_tiposdoc");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findTipodocByTipococ(string $tipodoc): ?object
    {
        $this->query->prepare("SELECT tipodoc, desces as descripcion FROM uimpadm.vprext_tiposdoc WHERE tipodoc = :tipodoc");
        $this->query->bindParam('tipodoc', $tipodoc);
        return $this->query->execute()->fetchObject();
    }

    public function findTiposDocumentoIdentidad(): array
    {
        $this->query->prepare("SELECT tipodoc, desces as descripcion FROM uimpadm.vprext_tiposdoc WHERE tipodoc IN ('NIF', 'NIE', 'PAS')");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAllPaises(): array
    {
        $this->query->prepare("SELECT codalf, nombes as nombre FROM uimpadm.vprext_paises");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findPaisesByCodalf(string $codalf): array
    {
        $this->query->prepare("SELECT codalf, nombes as nombre FROM uimpadm.vprext_paises WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAllNacionalidades(): array
    {
        $this->query->prepare("SELECT codalf, nacies as nombre FROM uimpadm.vprext_paises");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findNacipnalidadesByCodalf(string $codalf): array
    {
        $this->query->prepare("SELECT codalf, nacies as nombre FROM uimpadm.vprext_paises WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAllInformacionByCodalf(): array
    {
        $sql = "SELECT valor, val_desces as descripcion FROM uimpadm.vprext_informacion WHERE activo = 'S' AND mostrar = 'S'";
        $this->query->prepare($sql);
        return $this->query->execute()->fetchObjectAll();
    }

    public function findInformacionByCodalf(string $codalf): ?object
    {
        $sql = "SELECT valor, val_desces as descripcion FROM uimpadm.vprext_informacion WHERE codalf = :codalf AND activo = 'S' AND mostrar = 'S'";
        $this->query->prepare($sql);
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }

    public function findAllAlojamiento(): array
    {
        $this->query->prepare("SELECT tipo, desces as descripcion FROM uimpadm.vprext_alojamientos");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAlojamientoByTipo(string $tipo): ?object
    {
        $this->query->prepare("SELECT tipo, desces as descripcion FROM uimpadm.vprext_alojamientos WHERE tipo = :tipo");
        $this->query->bindParam('tipo', $tipo);
        return $this->query->execute()->fetchObject();
    }

    public function findAllSexos(): array
    {
        $this->query->prepare("SELECT codalf, desces as descripcion FROM uimpadm.vprext_sexos");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findSexoByCodalf(string $codalf): ?object
    {
        $this->query->prepare("SELECT codalf, desces as descripcion FROM uimpadm.vprext_sexos WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }

    public function findAllMetodosPago(): array
    {
        $this->query->prepare("SELECT codalf, desces as descripcion FROM uimpadm.vprext_metodos_pago");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findMetodoPagoByCodalf(string $codalf): ?object
    {
        $this->query->prepare("SELECT codalf, desces as descripcion FROM uimpadm.vprext_metodos_pago WHERE codalf = :codalf");
        $this->query->bindParam('codalf', $codalf);
        return $this->query->execute()->fetchObject();
    }

    public function findAllEstadosPreferencias(): array
    {
        $this->query->prepare("SELECT id, desces as descripcion FROM uimpadm.vprext_estados_pref WHERE id <> 'B'");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findEstadoPreferenciasByCodalf(string $id): ?object
    {
        $this->query->prepare("SELECT id, desces as descripcion FROM uimpadm.vprext_estados_pref WHERE id = :id");
        $this->query->bindParam('id', $id);
        return $this->query->execute()->fetchObject();
    }

    public function findAllMeses(): array
    {
        $this->query->prepare("SELECT mes, desces, descen FROM uimpadm.vprext_meses ORDER BY 1 ASC");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findMesByCodnum(string $codnum): ?object
    {
        $this->query->prepare("SELECT mes, desces, descen FROM uimpadm.vprext_meses WHERE mes = :codnum AND activo = 'S'");
        $this->query->bindParam('codnum', $codnum);
        return $this->query->execute()->fetchObject();
    }   

    public function findAllSemanas(): array
    {
        $this->query->prepare("SELECT numero, desces, descen FROM uimpadm.vprext_semanas WHERE activo = 'S' ORDER BY numero");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findAllSemanasIncludingInactive(): array
    {
        $this->query->prepare("SELECT numero, desces, descen FROM uimpadm.vprext_semanas ORDER BY numero");
        return $this->query->execute()->fetchObjectAll();
    }

    public function findSemanaByNumero(string $numero): ?object
    {
        $this->query->prepare("SELECT numero, desces, descen FROM uimpadm.vprext_semanas WHERE numero = :numero AND activo = 'S'");
        $this->query->bindParam('numero', $numero);
        return $this->query->execute()->fetchObject();
    }

    public function findSemanaByNumeroIncludingInactive(string $numero): ?object
    {
        $this->query->prepare('SELECT numero FROM uimpadm.vprext_semanas WHERE numero = :numero');
        $this->query->bindParam(':numero', $numero);
        return $this->query->execute()->fetchObject();
    }
}
