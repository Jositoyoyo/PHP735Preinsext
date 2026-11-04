<?php

namespace Preinsext\Presentation\Pdf;

use Preinsext\Application\ReadModel\SolicitudReadModel;

class createPDFName
{
    public static function createFromSolicitudReadModel(SolicitudReadModel $solicitudReadModel) : string
    {
        return date('y-m-d') . '_' . ($solicitudReadModel->getReferencia() ?: $solicitudReadModel->getCodnum()) . '.pdf';
    }
}
