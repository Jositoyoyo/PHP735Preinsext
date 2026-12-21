<?php

namespace Backoffice\Application\ReadModel\Curso;

class CursoListItemReadModel
{

    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $codalf;
    /** @var string|null */
    private $nomes;
    /** @var string|null */
    private $tipoCodalf;
    /** @var string|null */
    private $numSemanas;
    /** @var string|null */
    private $mes;
    /** @var string|null */
    private $fechaInicio;
    /** @var string|null */
    private $fechaFin;
    /** @var string|null */
    private $activo;
     /** @var string|null */
    private $semanaDesces;
     /** @var string|null */
    private $semanaDescen;
     /** @var string|null */
    private $mesDesces;
     /** @var string|null */
    private $mesDescen;
     /** @var string|null */
    private $fechaInicioIso;
     /** @var string|null */
    private $fechaFinIso;

    public function __construct(
        ?string $codnum,
        ?string $codalf,
        ?string $nomes,
        ?string $tipoCodalf,
        ?string $numSemanas,
        ?string $mes,
        ?string $fechaInicio,
        ?string $fechaFin,
        ?string $activo,
        ?string $semanaDesces = null,
        ?string $semanaDescen = null,
        ?string $mesDesces = null,
        ?string $mesDescen = null,
        ?string $fechaInicioIso = null,
        ?string $fechaFinIso = null
    ) {
        $this->codnum = $codnum;
        $this->codalf = $codalf;
        $this->nomes = $nomes;
        $this->tipoCodalf = $tipoCodalf;
        $this->numSemanas = $numSemanas;
        $this->mes = $mes;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->activo = $activo;
        $this->semanaDesces = $semanaDesces;
        $this->semanaDescen = $semanaDescen;
        $this->mesDesces = $mesDesces;
        $this->mesDescen = $mesDescen;
        $this->fechaInicioIso = $fechaInicioIso;
        $this->fechaFinIso = $fechaFinIso;
    }

    public function getCodnum(): ?string
    {
        return $this->codnum;
    }

    public function getCodalf(): ?string
    {
        return $this->codalf;
    }

    public function getNomes(): ?string
    {
        return $this->nomes;
    }

    public function getTipoCodalf(): ?string
    {
        return $this->tipoCodalf;
    }

    public function getNumSemanas(): ?string
    {
        return $this->numSemanas;
    }

    public function getMes(): ?string
    {
        return $this->mes;
    }

    public function getFechaInicio(): ?string
    {
        return $this->fechaInicio;
    }

    public function getFechaFin(): ?string
    {
        return $this->fechaFin;
    }

    public function getActivo(): ?string
    {
        return $this->activo;
    }

    public function isActivo(): bool
    {
        return $this->activo === 'S';
    }

    public function getSemanaDesces(): ?string { return $this->semanaDesces; }
    public function getSemanaDescen(): ?string { return $this->semanaDescen; }
    public function getMesDesces(): ?string { return $this->mesDesces; }
    public function getMesDescen(): ?string { return $this->mesDescen; }
    public function getFechaInicioIso(): ?string { return $this->fechaInicioIso; }
    public function getFechaFinIso(): ?string { return $this->fechaFinIso; }
}
