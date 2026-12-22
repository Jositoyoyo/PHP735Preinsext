<?php

namespace Backoffice\Domain\Repository\Solicitud;

use Backoffice\Domain\Entity\Solicitud\Solicitud;

interface SolicitudRepositoryInterface
{
    public function findByCodnum(string $codnum) : ?Solicitud;
    public function existsByCursoCodnum(string $cursoCodnum): bool;
    public function assignCurso(string $codnum, ?string $cursoCodnum): void;
    public function delete(string $codnum): void;
}
