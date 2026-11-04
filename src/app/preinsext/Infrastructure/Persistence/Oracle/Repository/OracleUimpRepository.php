<?php

namespace Preinsext\Infrastructure\Persistence\Oracle\Repository;

use Preinsext\Application\Abstractions\Repository\UimpRepositoryInterface;
use Preinsext\Infrastructure\Persistence\Oracle\Database\PrextUimp;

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

    public function findTiposDocumentoActivos(): array
    {
        return $this->repository->findTiposDocumentoActivos();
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
        return $this->repository->findAllInformacionByCodalf($codalf);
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

    
}
