<?php

namespace Backoffice\Domain\Entity\Presupuesto;

final class PresupuestoEstado
{
    public const BORRADOR = 'BORRADOR';
    public const EMITIDO = 'EMITIDO';
    public const ENVIADO = 'ENVIADO';
    public const ERROR_ENVIO = 'ERROR_ENVIO';
    public const ANULADO = 'ANULADO';

    public static function isValid(string $estado): bool
    {
        return in_array($estado, [
            self::BORRADOR,
            self::EMITIDO,
            self::ENVIADO,
            self::ERROR_ENVIO,
            self::ANULADO,
        ], true);
    }
}
