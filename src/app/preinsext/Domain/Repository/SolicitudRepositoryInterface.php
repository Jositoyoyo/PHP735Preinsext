<?php

namespace Preinsext\Domain\Repository;

use Preinsext\Domain\Entity\Solicitud;

interface SolicitudRepositoryInterface
{
    public function findByTipoDocNumdoc(string $tipodoc, string $numdoc): array;
    public function findOneUltimaNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud;
    public function findOneByCodnum(string $codnum): ?Solicitud;
    public function findOneBorradorByCodnum(string $codnum): ?Solicitud;
    public function findOneBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): ?Solicitud;
    public function findNoBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array;
    public function findByTipoDocNumIdEstado(string $tipodoc, string $numdoc, string $id_estado): array;
    public function findBorradorByTipoDocNumDoc(string $tipodoc, string $numdoc): array;
    public function nuevaSolicitud(Solicitud $solicitud): string;
    public function actualizarSolicitud(Solicitud $solicitud): void;
    public function borrarSolicitud(string $codnum): void;
    public function registrarSolicitud(Solicitud $solicitud): void;
}
