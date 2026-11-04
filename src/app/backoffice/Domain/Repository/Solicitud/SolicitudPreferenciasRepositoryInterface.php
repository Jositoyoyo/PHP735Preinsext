<?php

namespace Backoffice\Domain\Repository\Solicitud;

use Backoffice\Domain\Entity\Solicitud\SolicitudPreferencias;

interface SolicitudPreferenciasRepositoryInterface
{
    public function findOneBySolCodnum(string $codnum) : ?SolicitudPreferencias;
    public function findOneByIdEstado(string $codnum) : ?SolicitudPreferencias;
    public function update(SolicitudPreferencias $update): void;
}
