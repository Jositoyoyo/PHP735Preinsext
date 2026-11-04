<?php

namespace Backoffice\Application\ReadModel\Recibo;

class ReciboListReadModel
{
    /** @var string */
    private $solicitudId;

    public function __construct(string $solicitudId)
    {
        $this->solicitudId = trim($solicitudId);
    }

    public function getSolicitudId(): string
    {
        return $this->solicitudId;
    }
}
