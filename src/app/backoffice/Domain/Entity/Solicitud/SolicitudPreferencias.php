<?php

namespace Backoffice\Domain\Entity\Solicitud;

class SolicitudPreferencias
{
    /** @var string */
    private $solCodnum;

    /** @var string|null */
    private $idEstado;

    /** @var string|null */
    private $descripcionEstado;

    /** @var \DateTimeInterface|null */
    private $fechaAlta;

    /** @var \DateTimeInterface|null */
    private $fechaModificacion;

    /** @var string|null */
    private $observaciones;

    /** @var string|null */
    private $motivosDenegacion;

    private function __construct(
        string $solCodnum,
        ?string $idEstado,
        ?string $descripcionEstado,
        ?\DateTimeInterface $fechaAlta,
        ?\DateTimeInterface $fechaModificacion,
        ?string $observaciones,
        ?string $motivosDenegacion
    ) {
        $this->solCodnum = $solCodnum;
        $this->idEstado = $idEstado;
        $this->descripcionEstado = $descripcionEstado;
        $this->fechaAlta = $fechaAlta;
        $this->fechaModificacion = $fechaModificacion;
        $this->observaciones = $observaciones;
        $this->motivosDenegacion = $motivosDenegacion;
    }

    public static function create(
        string $solCodnum,
        ?string $idEstado,
        ?string $descripcionEstado,
        ?\DateTimeInterface $fechaAlta,
        ?\DateTimeInterface $fechaModificacion,
        ?string $observaciones,
        ?string $motivosDenegacion
    ): self {
        return new self(
            $solCodnum,
            $idEstado,
            $descripcionEstado,
            $fechaAlta,
            $fechaModificacion,
            $observaciones,
            $motivosDenegacion
        );
    }
    public function getSolCodnum(): string { return $this->solCodnum; }
    public function setSolCodnum(string $solCodnum): void { $this->solCodnum = $solCodnum; }

    public function getIdEstado(): ?string { return $this->idEstado; }
    public function setIdEstado(?string $idEstado): void { $this->idEstado = $idEstado; }

    public function getDescripcionEstado(): ?string { return $this->descripcionEstado; }
    public function setDescripcionEstado(?string $descripcionEstado): void { $this->descripcionEstado = $descripcionEstado; }

    public function getFechaAlta(): ?\DateTimeInterface { return $this->fechaAlta; }
    public function setFechaAlta(?\DateTimeInterface $fechaAlta): void { $this->fechaAlta = $fechaAlta; }

    public function getFechaModificacion(): ?\DateTimeInterface { return $this->fechaModificacion; }
    public function setFechaModificacion(?\DateTimeInterface $fechaModificacion): void { $this->fechaModificacion = $fechaModificacion; }

    public function getObservaciones(): ?string { return $this->observaciones; }
    public function setObservaciones(?string $observaciones): void { $this->observaciones = $observaciones; }

    public function getMotivosDenegacion(): ?string { return $this->motivosDenegacion; }
    public function setMotivosDenegacion(?string $motivosDenegacion): void { $this->motivosDenegacion = $motivosDenegacion; }
}
