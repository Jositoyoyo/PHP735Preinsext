<?php

namespace Backoffice\Domain\Entity\Tasa;

final class TasaOrigin
{
    public const MANUAL = 'MANUAL';
    public const UXXI = 'UXXI';

    public static function isValid(string $origin): bool
    {
        return in_array($origin, [self::MANUAL, self::UXXI], true);
    }

    private function __construct()
    {
    }
}
