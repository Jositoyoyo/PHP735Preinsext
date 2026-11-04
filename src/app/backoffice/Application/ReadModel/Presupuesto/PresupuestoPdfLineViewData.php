<?php

namespace Backoffice\Application\ReadModel\Presupuesto;

final class PresupuestoPdfLineViewData
{
    /** @var string */
    private $orden;
    /** @var string */
    private $descripcion;
    /** @var string */
    private $importe;
    /** @var bool */
    private $muestraContexto;

    public function __construct(
        string $orden,
        string $descripcion,
        string $importe,
        bool $muestraContexto
    ) {
        $this->orden = $orden;
        $this->descripcion = $descripcion;
        $this->importe = $importe;
        $this->muestraContexto = $muestraContexto;
    }

    public function getOrden(): string { return $this->orden; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getImporte(): string { return $this->importe; }
    public function isMuestraContexto(): bool { return $this->muestraContexto; }
}
