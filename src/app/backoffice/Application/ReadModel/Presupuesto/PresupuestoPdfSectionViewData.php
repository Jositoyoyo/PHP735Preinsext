<?php

namespace Backoffice\Application\ReadModel\Presupuesto;

final class PresupuestoPdfSectionViewData
{
    /** @var string */
    private $codigo;
    /** @var string */
    private $tituloKey;
    /** @var string */
    private $perfilColumnas;
    /** @var array */
    private $lineas;
    /** @var string */
    private $subtotal;
    /** @var \DateTimeInterface|null */
    private $fechaInicio;
    /** @var \DateTimeInterface|null */
    private $fechaFin;
    /** @var string|null */
    private $numeroHoras;
    /** @var string|null */
    private $numeroSemanas;

    public function __construct(
        string $codigo,
        string $tituloKey,
        string $perfilColumnas,
        array $lineas,
        string $subtotal,
        ?\DateTimeInterface $fechaInicio,
        ?\DateTimeInterface $fechaFin,
        ?string $numeroHoras,
        ?string $numeroSemanas
    ) {
        $this->codigo = $codigo;
        $this->tituloKey = $tituloKey;
        $this->perfilColumnas = $perfilColumnas;
        $this->lineas = $lineas;
        $this->subtotal = $subtotal;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->numeroHoras = $numeroHoras;
        $this->numeroSemanas = $numeroSemanas;
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getTituloKey(): string { return $this->tituloKey; }
    public function getPerfilColumnas(): string { return $this->perfilColumnas; }
    public function getLineas(): array { return $this->lineas; }
    public function getSubtotal(): string { return $this->subtotal; }
    public function getFechaInicio(): ?\DateTimeInterface { return $this->fechaInicio; }
    public function getFechaFin(): ?\DateTimeInterface { return $this->fechaFin; }
    public function getNumeroHoras(): ?string { return $this->numeroHoras; }
    public function getNumeroSemanas(): ?string { return $this->numeroSemanas; }
}
