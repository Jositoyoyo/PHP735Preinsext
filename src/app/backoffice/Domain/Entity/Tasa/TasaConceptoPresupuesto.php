<?php

namespace Backoffice\Domain\Entity\Tasa;

final class TasaConceptoPresupuesto  
{
    public const MATRICULA   = 'MATRICULA';
    public const ALOJAMIENTO = 'ALOJAMIENTO';
    public const DIA_EXTRA   = 'DIA_EXTRA';
    public const OTRO        = 'OTRO';

    public static function isValid(?string $value): bool
    {
        return $value === null || in_array($value, [
            self::MATRICULA,
            self::ALOJAMIENTO,
            self::DIA_EXTRA,
            self::OTRO,
        ], true);
    }
}
