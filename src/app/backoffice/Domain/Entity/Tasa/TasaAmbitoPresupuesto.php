<?php

namespace Backoffice\Domain\Entity\Tasa;

final class TasaAmbitoPresupuesto
{
    public const CEFE  = 'CEFE';
    public const CUCE  = 'CUCE';
    public const OTROS = 'GENERAL';

    public static function isValid(?string $value): bool
    {
        return $value === null || in_array($value, [
            self::CEFE,
            self::CUCE,
            self::OTROS,
        ], true);
    }
}
