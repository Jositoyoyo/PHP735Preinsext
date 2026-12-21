<?php

namespace Backoffice\Application\ReadModel\Curso;

class CursoDetailReadModel
{
    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $codalf;
    /** @var string|null */
    private $nomes;
    /** @var string|null */
    private $nomen;
    /** @var string|null */
    private $desces;
    /** @var string|null */
    private $descen;
    /** @var string|null */
    private $centro;
    /** @var string|null */
    private $anyAnyaca;
    /** @var string|null */
    private $tipoCodalf;
    /** @var string|null */
    private $fechaInicio;
    /** @var string|null */
    private $fechaFin;
    /** @var string|null */
    private $numhor;
    /** @var string|null */
    private $numSemanas;
    /** @var string|null */
    private $mes;
    /** @var string|null */
    private $anio;
    /** @var string|null */
    private $activo;
    /** @var string|null */
    private $tipoCursoCodnum;

    public function __construct(
        ?string $codnum,
        ?string $codalf,
        ?string $nomes,
        ?string $nomen,
        ?string $desces,
        ?string $descen,
        ?string $centro,
        ?string $anyAnyaca,
        ?string $tipoCodalf,
        ?string $fechaInicio,
        ?string $fechaFin,
        ?string $numhor,
        ?string $numSemanas,
        ?string $mes,
        ?string $anio,
        ?string $activo,
        ?string $tipoCursoCodnum = null
    ) {
        $this->codnum = $codnum;
        $this->codalf = $codalf;
        $this->nomes = $nomes;
        $this->nomen = $nomen;
        $this->desces = $desces;
        $this->descen = $descen;
        $this->centro = $centro;
        $this->anyAnyaca = $anyAnyaca;
        $this->tipoCodalf = $tipoCodalf;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->numhor = $numhor;
        $this->numSemanas = $numSemanas;
        $this->mes = $mes;
        $this->anio = $anio;
        $this->activo = $activo;
        $this->tipoCursoCodnum = $tipoCursoCodnum;
    }

    public function getCodnum(): ?string { return $this->codnum; }
    public function getCodalf(): ?string { return $this->codalf; }
    public function getNomes(): ?string { return $this->nomes; }
    public function getNomen(): ?string { return $this->nomen; }
    public function getDesces(): ?string { return $this->desces; }
    public function getDescen(): ?string { return $this->descen; }
    public function getCentro(): ?string { return $this->centro; }
    public function getAnyAnyaca(): ?string { return $this->anyAnyaca; }
    public function getTipoCodalf(): ?string { return $this->tipoCodalf; }
    public function getTipoCursoCodnum(): ?string { return $this->tipoCursoCodnum; }
    public function getFechaInicio(): ?string { return $this->fechaInicio; }
    public function getFechaFin(): ?string { return $this->fechaFin; }
    public function getNumhor(): ?string { return $this->numhor; }
    public function getNumSemanas(): ?string { return $this->numSemanas; }
    public function getMes(): ?string { return $this->mes; }
    public function getAnio(): ?string { return $this->anio; }
    public function getActivo(): ?string { return $this->activo; }
    public function isActivo(): bool { return $this->activo === 'S'; }
}
