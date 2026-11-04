<?php

namespace Backoffice\Application\ReadModel\Tasa;

class TasaDetailReadModel
{
    /** @var string */
    private $id;
    /** @var string|null */
    private $uxxiId;
    /** @var string */
    private $cursoCodigo;
    /** @var string */
    private $anyoAcademico;
    /** @var string */
    private $descripcion;
    /** @var string|null */
    private $descripcionIngles;
    /** @var string */
    private $importe;
    /** @var string */
    private $origen;
    /** @var string|null */
    private $fechaImportacion;
    /** @var string */
    private $fechaCreacion;
    /** @var string */
    private $fechaActualizacion;
    /** @var string|null */
    private $conceptoPresupuesto;
    /** @var string|null */
    private $ambitoPresupuesto;

    public function __construct(
        string $id,
        ?string $uxxiId,
        string $cursoCodigo,
        string $anyoAcademico,
        string $descripcion,
        ?string $descripcionIngles,
        string $importe,
        string $origen,
        ?string $fechaImportacion,
        string $fechaCreacion,
        string $fechaActualizacion,
        ?string $conceptoPresupuesto = null,
        ?string $ambitoPresupuesto = null
    ) {
        $this->id = $id;
        $this->uxxiId = $uxxiId;
        $this->cursoCodigo = $cursoCodigo;
        $this->anyoAcademico = $anyoAcademico;
        $this->descripcion = $descripcion;
        $this->descripcionIngles = $descripcionIngles;
        $this->importe = $importe;
        $this->origen = $origen;
        $this->fechaImportacion = $fechaImportacion;
        $this->fechaCreacion = $fechaCreacion;
        $this->fechaActualizacion = $fechaActualizacion;
        $this->conceptoPresupuesto = $conceptoPresupuesto;
        $this->ambitoPresupuesto = $ambitoPresupuesto;
    }

    public function getId(): string { return $this->id; }
    public function getUxxiId(): ?string { return $this->uxxiId; }
    public function getCursoCodigo(): string { return $this->cursoCodigo; }
    public function getAnyoAcademico(): string { return $this->anyoAcademico; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getDescripcionIngles(): ?string { return $this->descripcionIngles; }
    public function getImporte(): string { return $this->importe; }
    public function getOrigen(): string { return $this->origen; }
    public function getFechaImportacion(): ?string { return $this->fechaImportacion; }
    public function getFechaCreacion(): string { return $this->fechaCreacion; }
    public function getFechaActualizacion(): string { return $this->fechaActualizacion; }
    public function getConceptoPresupuesto(): ?string { return $this->conceptoPresupuesto; }
    public function getAmbitoPresupuesto(): ?string { return $this->ambitoPresupuesto; }
}
