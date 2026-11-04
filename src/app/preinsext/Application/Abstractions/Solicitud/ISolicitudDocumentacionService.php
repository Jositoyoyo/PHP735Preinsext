<?php

namespace Preinsext\Application\Abstractions\Solicitud;

use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Preinsext\Domain\Entity\Solicitud;

interface ISolicitudDocumentacionService
{
    public function gestionarDocumentacion(Solicitud $solicitud, SolicitudDocumentacionCommand $command): void;

    public function actualizarSolicitud(Solicitud $solicitud): void;
}

