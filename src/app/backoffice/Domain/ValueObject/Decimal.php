<?php

namespace Backoffice\Domain\ValueObject;

use Backoffice\Domain\Exception\InvalidPresupuestoException;

final class Decimal
{
    public static function normalize(string $value, bool $allowNegative = false): string
    {
        $value = str_replace(',', '.', trim($value));
        $pattern = $allowNegative
            ? '/^-?\d+(?:\.\d{1,2})?$/'
            : '/^\d+(?:\.\d{1,2})?$/';
        if (!preg_match($pattern, $value)) {
            throw new InvalidPresupuestoException('backoffice.presupuestos.messages.amount_invalid');
        }

        $negative = strpos($value, '-') === 0;
        $unsigned = ltrim($value, '-');
        list($integer, $decimal) = array_pad(explode('.', $unsigned, 2), 2, '');
        $integer = ltrim($integer, '0');
        $integer = $integer === '' ? '0' : $integer;
        if (strlen($integer) > 10) {
            throw new InvalidPresupuestoException('backoffice.presupuestos.messages.amount_invalid');
        }

        $normalized = $integer . '.' . str_pad($decimal, 2, '0');
        return $negative && $normalized !== '0.00' ? '-' . $normalized : $normalized;
    }

    public static function add(string $left, string $right): string
    {
        return self::fromCents(self::toCents($left) + self::toCents($right));
    }

    public static function subtract(string $left, string $right): string
    {
        return self::fromCents(self::toCents($left) - self::toCents($right));
    }

    public static function multiply(string $value, string $quantity): string
    {
        $quantity = trim($quantity);
        if (preg_match('/^[1-9]\d*$/', $quantity) !== 1) {
            throw new InvalidPresupuestoException('backoffice.presupuestos.messages.quantity_invalid');
        }
        return self::fromCents(self::toCents($value) * (int) $quantity);
    }

    public static function toCents(string $value): int
    {
        $value = self::normalize($value, true);
        $negative = strpos($value, '-') === 0;
        $value = ltrim($value, '-');
        list($integer, $decimal) = explode('.', $value);
        $cents = ((int) $integer * 100) + (int) $decimal;
        return $negative ? -$cents : $cents;
    }

    public static function fromCents(int $cents): string
    {
        $negative = $cents < 0;
        $cents = abs($cents);
        $value = intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
        return $negative ? '-' . $value : $value;
    }
}
