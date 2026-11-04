<?php

namespace Backoffice\Application\Abstractions\Mail;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;

interface CartaConfirmacionMatriculaEmailRendererInterface
{
    /** @return array{subject: string, html: string} */
    public function render(SolicitudDetailReadModel $solicitud, ?string $note): array;
}
