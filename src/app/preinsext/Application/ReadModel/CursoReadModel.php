<?php

namespace Preinsext\Application\ReadModel;

class CursoReadModel
{

    /** @var string|null */
    private $codnum;
    /** @var string|null */
    private $codalf;
    /** @var string|null */
    private $nombre;
    /** @var string|null */
    private $descripcion;
    /** @var string|null */
    private $centro;
    /** @var string|null */
    private $any_anyaca;
    /** @var string|null */
    private $tipo_codalf;
    /** @var string|null */
    private $fecha_inicio;
    /** @var string|null */
    private $fecha_fin;
    /** @var string|null */
    private $numhor;
    /** @var int|null */
    private $num_semanas;
    /** @var int|null */
    private $mes;
    /** @var int|null */
    private $anio;
    /** @var string|null */
    private $semana;

    private function __construct() {}

    public static function create(
        ?string $codnum,
        ?string $codalf,
        ?string $nombre,
        ?string $descripcion,
        ?string $centro,
        ?string $any_anyaca,
        ?string $tipo_codalf,
        ?string $fecha_inicio,
        ?string $fecha_fin,
        ?string $numhor,
        ?int $num_semanas,
        ?int $mes,
        ?int $anio,
        ?string $semana
    ) : self {
        $self = new self();
        $self->codnum = $codnum;
        $self->codalf = $codalf;
        $self->nombre = $nombre;
        $self->descripcion = $descripcion;
        $self->centro = $centro;
        $self->any_anyaca = $any_anyaca;
        $self->tipo_codalf = $tipo_codalf;
        $self->fecha_inicio = $fecha_inicio;
        $self->fecha_fin = $fecha_fin;
        $self->numhor = $numhor;
        $self->num_semanas = $num_semanas;
        $self->mes = $mes;
        $self->anio = $anio;
        $self->semana = $semana;
        return $self;
    }

    public function getCodnum(): ?string { return $this->codnum; }
    public function getCodalf(): ?string { return $this->codalf; }
    public function getNombre(): ?string { return $this->nombre; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getCentro(): ?string { return $this->centro; }
    public function getAnyAnyaca(): ?string { return $this->any_anyaca; }
    public function getAny_anyaca(): ?string { return $this->any_anyaca; }
    public function getTipoCodalf(): ?string { return $this->tipo_codalf; }
    public function getFechaInicio(): ?string { return $this->fecha_inicio; }
    public function getFechaFin(): ?string { return $this->fecha_fin; }
    public function getNumhor(): ?string { return $this->numhor; }
    public function getNumSemanas(): ?int { return $this->num_semanas; }
    public function getMes(): ?int { return $this->mes; }
    public function getAnio(): ?int { return $this->anio; }
    public function getSemana(): ?string { return $this->semana; }
}
