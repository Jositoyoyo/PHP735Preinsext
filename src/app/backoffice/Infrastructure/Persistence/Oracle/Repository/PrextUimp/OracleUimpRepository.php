<?php

namespace Backoffice\Infrastructure\Persistence\Oracle\Repository\PrextUimp;

use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Oracle\Database\PrextUimp;

/**
 * Catalogo de datos de la aplicacion
 */
class OracleUimpRepository implements UimpRepositoryInterface
{
    /** @var PrextUimp */
    private $repository;
    
    public function __construct(PrextUimp $repository)
    {
        $this->repository = $repository;
    }

    public function findAllTiposdoc(): array
    {
        return $this->repository->findAllTiposdoc();
    }

    public function findTipodocByTipococ(string $tipodoc): ?object
    {
        return $this->repository->findTipodocByTipococ($tipodoc);
    }

    public function findTiposDocumentoIdentidad(): array
    {
        return $this->repository->findTiposDocumentoIdentidad();
    }

    public function findAllPaises(): array
    {
        return $this->repository->findAllPaises();
    }

    public function findPaisesByCodalf(string $codalf): array
    {
        return $this->repository->findPaisesByCodalf($codalf);
    }

    public function findAllNacionalidades(): array
    {
        return $this->repository->findAllNacionalidades();
    }

    public function findNacipnalidadesByCodalf(string $codalf): array
    {
        return $this->repository->findNacipnalidadesByCodalf($codalf);
    }

    public function findAllInformacionByCodalf(string $codalf): array
    {
        return $this->repository->findAllInformacionByCodalf();
    }

    public function findInformacionByCodalf(string $codalf): ?object
    {
        return $this->repository->findInformacionByCodalf($codalf);
    }

    public function findAllAlojamiento(): array
    {
        return $this->repository->findAllAlojamiento();
    }

    public function findAlojamientoByTipo(string $tipo): ?object
    {
        return $this->repository->findAlojamientoByTipo($tipo);
    }

    public function findAllSexos(): array
    {
        return $this->repository->findAllSexos();
    }

    public function findSexoByCodalf(string $codalf): ?object
    {
        return $this->repository->findSexoByCodalf($codalf);
    }

    public function findAllMetodosPago(): array
    {
        return $this->repository->findAllMetodosPago();
    }

    public function findMetodoPagoByCodalf(string $codalf): ?object
    {
        return $this->repository->findMetodoPagoByCodalf($codalf);
    }

    public function findAllEstadosPreferencias(): array
    {
        return $this->repository->findAllEstadosPreferencias();
    }

    public function findEstadoPreferenciasByCodalf(string $id): ?object
    {
        return $this->repository->findEstadoPreferenciasByCodalf($id);
    }

    public function findAllMeses(): array
    {
        return $this->repository->findAllMeses();
    }

    public function findMesByCodnum(string $codnum): ?object
    {
        return $this->repository->findMesByCodnum($codnum);
    }

    public function findAllSemanas(): array
    {
        return $this->repository->findAllSemanas();
    }

    public function findAllSemanasIncludingInactive(): array
    {
        return $this->repository->findAllSemanasIncludingInactive();
    }

    public function findSemanaByNumero(string $numero): ?object
    {
        return $this->repository->findSemanaByNumero($numero);
    }

    public function findSemanaByNumeroIncludingInactive(string $numero): ?object
    {
        return $this->repository->findSemanaByNumeroIncludingInactive($numero);
    }

}
