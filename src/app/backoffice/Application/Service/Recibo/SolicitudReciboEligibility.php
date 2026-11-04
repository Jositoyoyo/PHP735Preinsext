<?php

namespace Backoffice\Application\Service\Recibo;

class SolicitudReciboEligibility
{
    private const EXCLUDED = ['B', 'P', 'D'];

    public function isEligible(?string $stateCode): bool
    {
        return $stateCode !== null && !in_array(strtoupper(trim($stateCode)), self::EXCLUDED, true);
    }
}
