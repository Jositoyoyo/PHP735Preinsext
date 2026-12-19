<?php

namespace Backoffice\Domain\Entity\Curso;

class Curso
{

     /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $tipoCursoCodnum;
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
    private $semana_desces;
    /** @var string|null */
    private $semana_descen;
    /** @var string|null */
    private $mes_desces;
    /** @var string|null */
    private $mes_descen;

    private function __construct() {}

    public static function create(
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
        ?string $activo = null,
        ?string $semanaDesces = null,
        ?string $semanaDescen = null,
        ?string $mesDesces = null,
        ?string $mesDescen = null,
        ?string $tipoCursoCodnum = null
    ): self {
        $self = new self();
        $self->codnum = $codnum;
        $self->tipoCursoCodnum = $tipoCursoCodnum;
        $self->codalf = $codalf;
        $self->nomes = $nomes;
        $self->nomen = $nomen;
        $self->desces = $desces;
        $self->descen = $descen;
        $self->centro = $centro;
        $self->anyAnyaca = $anyAnyaca;
        $self->tipoCodalf = $tipoCodalf;
        $self->fechaInicio = $fechaInicio;
        $self->fechaFin = $fechaFin;
        $self->numhor = $numhor;
        $self->numSemanas = $numSemanas;
        $self->mes = $mes;
        $self->anio = $anio;
        $self->activo = $activo;
        $self->semana_desces = $semanaDesces;
        $self->semana_descen = $semanaDescen;
        $self->mes_desces = $mesDesces;
        $self->mes_descen = $mesDescen;
        return $self;
    }

    public static function add(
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
        ?string $tipoCursoCodnum = null
    ): self {
        return self::create(
            null,
            $codalf,
            $nomes,
            $nomen,
            $desces,
            $descen,
            $centro,
            $anyAnyaca,
            $tipoCodalf,
            $fechaInicio,
            $fechaFin,
            $numhor,
            $numSemanas,
            $mes,
            $anio,
            'S', null, null, null, null, $tipoCursoCodnum
        );
    }

    public function actualizar(?string $codalf, ?string $nomes, ?string $nomen, ?string $desces, ?string $descen, ?string $centro, ?string $anyAnyaca, ?string $tipoCodalf, ?string $fechaInicio, ?string $fechaFin, ?string $numhor, ?string $numSemanas, ?string $mes, ?string $anio, ?string $tipoCursoCodnum): self
    {
        return self::create($this->codnum, $codalf, $nomes, $nomen, $desces, $descen, $centro, $anyAnyaca, $tipoCodalf, $fechaInicio, $fechaFin, $numhor, $numSemanas, $mes, $anio, $this->activo, $this->semana_desces, $this->semana_descen, $this->mes_desces, $this->mes_descen, $tipoCursoCodnum);
    }

    public function getCodnum(): ?string { return $this->codnum; }
    public function getTipoCursoCodnum(): ?string { return $this->tipoCursoCodnum; }
    public function getCodalf(): ?string { return $this->codalf; }
    public function getNomes(): ?string { return $this->nomes; }
    public function getNomen(): ?string { return $this->nomen; }
    public function getDesces(): ?string { return $this->desces; }
    public function getDescen(): ?string { return $this->descen; }
    public function getCentro(): ?string { return $this->centro; }
    public function getAnyAnyaca(): ?string { return $this->anyAnyaca; }
    public function getTipoCodalf(): ?string { return $this->tipoCodalf; }
    public function getFechaInicio(): ?string { return $this->fechaInicio; }
    public function getFechaFin(): ?string { return $this->fechaFin; }
    public function getNumhor(): ?string { return $this->numhor; }
    public function getNumSemanas(): ?string { return $this->numSemanas; }
    public function getMes(): ?string { return $this->mes; }
    public function getAnio(): ?string { return $this->anio; }
    public function getActivo(): ?string { return $this->activo; }
    public function getSemanaDesces(): ?string { return $this->semana_desces; }
    public function getSemanaDescen(): ?string { return $this->semana_descen; }
    public function getMesDesces(): ?string { return $this->mes_desces; }
    public function getMesDescen(): ?string { return $this->mes_descen; }
    public function isActivo(): bool { return $this->activo === 'S'; }
    public function getNombreCurso(): string{ return $this->codalf . ' - ' . $this->nomes; }

}
