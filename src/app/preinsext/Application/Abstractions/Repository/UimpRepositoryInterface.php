<?php

namespace Preinsext\Application\Abstractions\Repository;

interface UimpRepositoryInterface
{
    public function findAllTiposdoc(): array;

    public function findTipodocByTipococ(string $tipodoc): ?object;

    public function findTiposDocumentoActivos(): array;

    public function findAllPaises(): array;

    public function findPaisesByCodalf(string $codalf): array;

    public function findAllNacionalidades(): array;

    public function findNacipnalidadesByCodalf(string $codalf): array;

    public function findAllInformacionByCodalf(string $codalf): array;

    public function findInformacionByCodalf(string $codalf): ?object;

    public function findAllAlojamiento(): array;

    public function findAlojamientoByTipo(string $tipo): ?object;

    public function findAllSexos(): array;

    public function findSexoByCodalf(string $codalf): ?object;

    public function findAllMetodosPago(): array;

    public function findMetodoPagoByCodalf(string $codalf): ?object;
}
