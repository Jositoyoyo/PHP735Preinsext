<?php

namespace Backoffice\Application\ReadModel\Solicitud;

class SolicitudHistorialItemReadModel
{
    /** @var string|null */
    private $codnum;

    /** @var string|null */
    private $solCodnum;

    /** @var string|null */
    private $estadoAnterior;

    /** @var string|null */
    private $estadoAnteriorNombre;

    /** @var string|null */
    private $estadoNuevo;

    /** @var string|null */
    private $estadoNuevoNombre;

    /** @var string|null */
    private $usuario;

    /** @var string|null */
    private $observaciones;

    /** @var \DateTimeInterface|null */
    private $fecha;

    public function __construct(
        ?string $codnum,
        ?string $solCodnum,
        ?string $estadoAnterior,
        ?string $estadoAnteriorNombre,
        ?string $estadoNuevo,
        ?string $estadoNuevoNombre,
        ?string $usuario,
        ?string $observaciones,
        ?\DateTimeInterface $fecha
    ) {
        $this->codnum = $codnum;
        $this->solCodnum = $solCodnum;
        $this->estadoAnterior = $estadoAnterior;
        $this->estadoAnteriorNombre = $estadoAnteriorNombre;
        $this->estadoNuevo = $estadoNuevo;
        $this->estadoNuevoNombre = $estadoNuevoNombre;
        $this->usuario = $usuario;
        $this->observaciones = $observaciones;
        $this->fecha = $fecha;
    }

    public function getCodnum(): ?string
    {
        return $this->codnum;
    }

    public function getSolCodnum(): ?string
    {
        return $this->solCodnum;
    }

    public function getEstadoAnterior(): ?string
    {
        return $this->estadoAnterior;
    }

    public function getEstadoAnteriorNombre(): ?string
    {
        return $this->estadoAnteriorNombre;
    }

    public function getEstadoNuevo(): ?string
    {
        return $this->estadoNuevo;
    }

    public function getEstadoNuevoNombre(): ?string
    {
        return $this->estadoNuevoNombre;
    }

    public function getUsuario(): ?string
    {
        return $this->usuario;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function getFecha(): ?\DateTimeInterface
    {
        return $this->fecha;
    }
}
