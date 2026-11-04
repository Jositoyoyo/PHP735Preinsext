<?php

namespace Backoffice\Application\ReadModel\Solicitud;

class SolicitudDetailViewDataReadModel
{

    /** @var SolicitudDetailReadModel */
    private $solicitud;
    /** @var array */
    private $documentos;
    /** @var bool */
    private $hasRecibos;

    public function __construct(SolicitudDetailReadModel $solicitud, array $documentos = [], bool $hasRecibos = false)
    {
        $this->solicitud = $solicitud;
        $this->documentos = $documentos;
        $this->hasRecibos = $hasRecibos;
    }

    public function getSolicitud(): SolicitudDetailReadModel { return $this->solicitud; }
    public function getDocumentos(): array { return $this->documentos; }
    public function hasRecibos(): bool { return $this->hasRecibos; }

    public function getEstadoOptions(): array { return []; }

    public function getGestionFormData(): array
    {
        return [
            'id_estado'          => $this->solicitud->getIdEstado(),
            'observaciones'      => $this->solicitud->getObservaciones(),
            'motivos_denegacion' => $this->solicitud->getMotivosDenegacion(),
        ];
    }

}
