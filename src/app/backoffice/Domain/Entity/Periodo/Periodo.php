<?php

namespace Backoffice\Domain\Entity\Periodo;

class Periodo
{

    /** @var string */
    private $codnum;
    /** @var string */
    private $descripcion;
    /** @var \DateTimeInterface */
    private $fechaDesde;
    /** @var \DateTimeInterface */
    private $fechaHasta;
    /** @var string */
    private $anyoAcademico;
    /** @var bool */
    private $abierto;

    private function __construct() {}

    public static function create(
        string $descripcion,
        string $fechaDesde,
        string $fechaHasta,
        string $anyoAcademico,
        bool $abierto
    ) : self {
        $periodo = new self();
        $periodo->descripcion   = $descripcion;
        $periodo->fechaDesde    = $fechaDesde;
        $periodo->fechaHasta    = $fechaHasta;
        $periodo->anyoAcademico = $anyoAcademico;
        $periodo->abierto       = $abierto;

        return $periodo;
    }

    public function getCodnum(): string
    {
        return $this->codnum;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getFechaDesde(): \DateTimeInterface
    {
        return $this->fechaDesde;
    }

    public function getFechaHasta(): \DateTimeInterface
    {
        return $this->fechaHasta;
    }

    public function getAnyoAcademico(): string
    {
        return $this->anyoAcademico;
    }

    public function isAbierto(): bool
    {
        return $this->abierto;
    }
}
