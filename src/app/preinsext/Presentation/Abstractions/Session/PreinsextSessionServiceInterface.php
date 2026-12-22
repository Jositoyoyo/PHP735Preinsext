<?php

namespace Preinsext\Presentation\Abstractions\Session;

use Preinsext\Domain\Entity\Persona;
use Preinsext\Domain\Entity\Solicitud;

interface PreinsextSessionServiceInterface
{
    public function getSessionData();

    public function iniciarSesion(Persona $persona, ?string $anyAnyaca): void;

    public function cerrarSesion(): void;

    public function isAcceso(): bool;

    public function isIndentificacion(): bool;

    public function getSolCodnum(): ?string;

    public function getNombre(): ?string;

    public function getApellidos(): ?string;

    public function getEmail(): ?string;

    public function getReferencia(): ?string;

    public function getTipodoc(): ?string;

    public function getNumdoc(): ?string;

    public function getReferenciaRecordar(): bool;

    public function setAcceso(bool $acceso): void;

    public function setIndentificacion(bool $indentificacion): void;

    public function setSolCodnum(string $solCodnum): void;

    public function refreshFromSolicitud(Solicitud $solicitud): void;

    public function setReferenciaRecordar(bool $referenciaRecordar): void;
}
