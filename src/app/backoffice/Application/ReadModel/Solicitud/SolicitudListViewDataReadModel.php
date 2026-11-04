<?php

namespace Backoffice\Application\ReadModel\Solicitud;

class SolicitudListViewDataReadModel
{

    /** @var SolicitudListItemReadModel[] */
    private $solicitudes;

    /** @var int */
    private $total;

    public function __construct(array $solicitudes, int $total)
    {
        $this->solicitudes = $solicitudes;
        $this->total = $total;
    }

    public function getSolicitudes(): array { return $this->solicitudes; }
    public function getTotal(): int { return $this->total; }


}
