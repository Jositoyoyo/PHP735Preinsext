<?php

namespace Backoffice\Domain\Entity\Solicitud;

class SolicitudHistorial
{

    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $solCodnum;
    /** @var string|null */
    private $estadoAnterior;
    /** @var string|null */
    private $estadoNuevo;
    /** @var string|null */
    private $observaciones;
    /** @var string|null */
    private $usuario;
    /** @var \DateTimeInterface|null */
    private $falta;

    private function __construct(
        ?string $codnum,
        ?string $solCodnum,
        ?string $estadoAnterior,
        ?string $estadoNuevo,
        ?string $usuario,
        ?string $observaciones,
        ?\DateTimeInterface $falta
    ) {
        $this->codnum = $codnum;
        $this->solCodnum = $solCodnum;
        $this->estadoAnterior = $estadoAnterior;
        $this->estadoNuevo = $estadoNuevo;
        $this->usuario = $usuario;
        $this->observaciones = $observaciones;
        $this->falta = $falta;
    }

    public static function create(
        ?string $codnum,
        ?string $solCodnum,
        ?string $estadoAnterior,
        ?string $estadoNuevo,
        ?string $usuario,
        ?string $observaciones,
        ?\DateTimeInterface $falta
    ): self {
        return new self(
            $codnum,
            $solCodnum,
            $estadoAnterior,
            $estadoNuevo,
            $usuario,
            $observaciones,
            $falta
        );
    }

    public static function add(
        ?string $solCodnum,
        ?string $estadoAnterior,
        ?string $estadoNuevo,
        ?string $usuario,
        ?string $observaciones
    ): self {
        return new self(
            null,
            $solCodnum,
            $estadoAnterior,
            $estadoNuevo,
            $usuario,
            $observaciones,
            null
        );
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

    public function getEstadoNuevo(): ?string
    {
        return $this->estadoNuevo;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function getUsuario(): ?string
    {
        return $this->usuario;
    }

    public function getFalta(): ?\DateTimeInterface
    {
        return $this->falta;
    }

    public function getFecha(): ?\DateTimeInterface
    {
        return $this->falta;
    }
}
