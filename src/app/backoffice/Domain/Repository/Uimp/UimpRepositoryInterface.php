<?php

namespace Backoffice\Domain\Repository\Uimp;

interface UimpRepositoryInterface
{
    public function findAllTiposdoc(): array;

    public function findTipodocByTipococ(string $tipodoc): ?object;

    public function findTiposDocumentoIdentidad(): array;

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
    
    public function findAllEstadosPreferencias(): array;

    public function findEstadoPreferenciasByCodalf(string $id): ?object;

    public function findAllMeses(): array;

    public function findMesByCodnum(string $codnum): ?object;

    public function findAllSemanas(): array;

    public function findAllSemanasIncludingInactive(): array;

    public function findSemanaByNumero(string $numero): ?object;

    public function findSemanaByNumeroIncludingInactive(string $numero): ?object;
}
