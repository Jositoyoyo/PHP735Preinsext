<?php

namespace Backoffice\Application\ReadModel\Periodo;

class PeriodoListItemReadModel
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

    public function __construct(
        string $codnum,
        string $descripcion,
        \DateTimeInterface $fechaDesde,
        \DateTimeInterface $fechaHasta,
        string $anyoAcademico,
        bool $abierto
    ) {
        $this->codnum = $codnum;
        $this->descripcion = $descripcion;
        $this->fechaDesde = $fechaDesde;
        $this->fechaHasta = $fechaHasta;
        $this->anyoAcademico = $anyoAcademico;
        $this->abierto = $abierto;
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
