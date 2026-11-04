<?php

namespace Backoffice\Domain\Entity\Presupuesto;

use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\ValueObject\Decimal;

class PresupuestoLinea
{
    /** @var string|null */
    private $id;
    /** @var string */
    private $orden;
    /** @var string|null */
    private $tasaId;
    /** @var string|null */
    private $conceptoPresupuesto;
    /** @var string */
    private $descripcion;
    /** @var string */
    private $cantidad;
    /** @var string */
    private $precioUnitario;
    /** @var string */
    private $importe;

    private function __construct(
        ?string $id,
        string $orden,
        ?string $tasaId,
        string $descripcion,
        string $cantidad,
        string $precioUnitario,
        ?string $conceptoPresupuesto = null
    ) {
        $descripcion = trim($descripcion);
        $orden = trim($orden);
        $tasaId = self::nullableNumericId($tasaId);
        $conceptoPresupuesto = self::nullableCode($conceptoPresupuesto);
        $cantidad = trim($cantidad);

        if (
            ($id !== null && $id <= 0)
            || !self::isPositiveInteger($orden)
            || ($tasaId !== null && !self::isPositiveInteger($tasaId))
            || ($conceptoPresupuesto !== null && (
                $tasaId === null || mb_strlen($conceptoPresupuesto) > 20
            ))
            || $descripcion === ''
            || mb_strlen($descripcion) > 200
            || !self::isPositiveInteger($cantidad)
        ) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.line_invalid'
            );
        }

        $this->id = $id;
        $this->orden = $orden;
        $this->tasaId = $tasaId;
        $this->conceptoPresupuesto = $conceptoPresupuesto;
        $this->descripcion = $descripcion;
        $this->cantidad = $cantidad;
        $this->precioUnitario = Decimal::normalize($precioUnitario);
        $this->importe = Decimal::multiply($this->precioUnitario, $cantidad);
    }

    public static function create(
        string $orden,
        ?string $tasaId,
        string $descripcion,
        string $cantidad,
        string $precioUnitario,
        ?string $conceptoPresupuesto = null
    ): self {
        return new self(
            null,
            $orden,
            $tasaId,
            $descripcion,
            $cantidad,
            $precioUnitario,
            $conceptoPresupuesto
        );
    }

    public static function reconstitute(
        string $id,
        string $orden,
        ?string $tasaId,
        string $descripcion,
        string $cantidad,
        string $precioUnitario,
        ?string $conceptoPresupuesto = null
    ): self {
        if ($id <= 0) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.line_invalid'
            );
        }

        return new self(
            $id,
            $orden,
            $tasaId,
            $descripcion,
            $cantidad,
            $precioUnitario,
            $conceptoPresupuesto
        );
    }

    private static function nullableCode(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private static function nullableNumericId(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private static function isPositiveInteger(string $value): bool
    {
        return preg_match('/^[1-9]\d*$/', $value) === 1;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getOrden(): string
    {
        return $this->orden;
    }

    public function getTasaId(): ?string
    {
        return $this->tasaId;
    }

    public function getConceptoPresupuesto(): ?string
    {
        return $this->conceptoPresupuesto;
    }

    public function hasCompleteRateSnapshot(): bool
    {
        return $this->tasaId !== null && $this->conceptoPresupuesto !== null;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getCantidad(): string
    {
        return $this->cantidad;
    }

    public function getPrecioUnitario(): string
    {
        return $this->precioUnitario;
    }

    public function getImporte(): string
    {
        return $this->importe;
    }
}
