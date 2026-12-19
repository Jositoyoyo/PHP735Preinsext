<?php

namespace Preinsext\Application\Abstractions\Solicitud;

use Preinsext\Application\ReadModel\SolicitudReadModel;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Entity\Solicitud;

interface ISolicitudViewService
{
    public function getSolicitud(string $codnum): ?Solicitud;

    public function getSolicitudDetalle(string $codnum): ?SolicitudReadModel;

    public function getDatosPersonales(string $codnum, string $tipoDoc, string $numDoc): ?Solicitud;

    public function getTipoDoc(string $codnum, string $tipeDoc): ?Documentacion;

    public function getTipoCursos(string $anyAnyaca): array;

    public function getCursosCuce(string $anyAnyaca): array;
}
