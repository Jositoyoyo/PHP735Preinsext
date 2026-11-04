<?php

namespace Backoffice\Application\ReadModel\Presupuesto;

class SelectablePresupuestoTasaReadModel
{
    /** @var string */
    private $id;
    /** @var string */
    private $conceptoPresupuesto;
    /** @var string */
    private $descripcion;
    /** @var string */
    private $importe;

    public function __construct(
        string $id,
        string $conceptoPresupuesto,
        string $descripcion,
        string $importe
    ) {
        $this->id = $id;
        $this->conceptoPresupuesto = $conceptoPresupuesto;
        $this->descripcion = $descripcion;
        $this->importe = $importe;
    }

    public function getId(): string { return $this->id; }
    public function getConceptoPresupuesto(): string
    {
        return $this->conceptoPresupuesto;
    }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getImporte(): string { return $this->importe; }
}
