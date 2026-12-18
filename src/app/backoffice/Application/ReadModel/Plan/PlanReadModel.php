<?php

namespace Backoffice\Application\ReadModel\Plan;

use DateTimeImmutable;

class PlanReadModel 
{
    
    /** @var string|null */
    private $codalf;
    /** @var string|null */
    private $steCodalf;
    /** @var string|null */
    private $nomid1;
    /** @var string|null */
    private $nomid3;
    /** @var string|null */
    private $graCodnum;
    /** @var string|null */
    private $centro;
    /** @var string|null */
    private $centroNom;
    /** @var string|null */
    private $anyAnyaca;
    /** @var string|null */
    private $tipoCodalf;
    /** @var string|null */
    private $tipocurso;
    /** @var string|null */
    private $fechaInicio;
    /** @var string|null */
    private $fechaFin;
    /** @var string|null */
    private $numhor;
    /** @var string|null */
    private $descripcion;
    /** @var string|null */
    private $descripcionCorta;

    private function __construct() {}

    public static function create(
        ?string $codalf,
        ?string $steCodalf,
        ?string $nomid1,
        ?string $nomid3,
        ?string $graCodnum,
        ?string $centro,
        ?string $centroNom,
        ?string $anyAnyaca,
        ?string $tipoCodalf,
        ?string $tipocurso,
        ?string $fechaInicio,
        ?string $fechaFin,
        ?string $numhor,
        ?string $descripcion,
        ?string $descripcionCorta
    ): self {
        $self = new self();
        $self->codalf = $codalf;
        $self->steCodalf = $steCodalf;
        $self->nomid1 = $nomid1;
        $self->nomid3 = $nomid3;
        $self->graCodnum = $graCodnum;
        $self->centro = $centro;
        $self->centroNom = $centroNom;
        $self->anyAnyaca = $anyAnyaca;
        $self->tipoCodalf = $tipoCodalf;
        $self->tipocurso = $tipocurso;
        $self->fechaInicio =  self::parseDate($fechaInicio);
        $self->fechaFin = self::parseDate($fechaFin);
        $self->numhor = $numhor;
        $self->descripcion = $descripcion;
        $self->descripcionCorta = $descripcionCorta;

        return $self;
    }

    private static function parseDate(?string $value): ?DateTimeImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }

        $formats = ['Y-m-d', 'd/m/y', 'd-m-y', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'Ymd'];
        foreach ($formats as $format) {
            $date = DateTimeImmutable::createFromFormat('!' . $format, $value);
            if ($date instanceof DateTimeImmutable && $date->format($format) === $value) {
                return $date;
            }
        }

        return null;
    }

    public function getCodalf() : ?string
    {
        return $this->codalf;
    }

    public function getSteCodalf() : ?string
    {
        return $this->steCodalf;
    }

    public function getNomid1() : ?string
    {
        return $this->nomid1;
    }

    public function getNomid3() : ?string
    {
        return $this->nomid3;
    }

    public function getGraCodnum() : ?string
    {
        return $this->graCodnum;
    }

    public function getCentro() : ?string   
    {
        return $this->centro;
    }

    public function getCentroNom() : ?string
    {
        return $this->centroNom;
    }

    public function getAnyAnyaca() : ?string
    {
        return $this->anyAnyaca;
    }

    public function getTipoCodalf() : ?string
    {
        return $this->tipoCodalf;
    }

    public function getTipocurso() : ?string
    {
        return $this->tipocurso;
    }

    public function getFechaInicio() : ?DateTimeImmutable
    {
        return $this->fechaInicio;
    }

    public function getFechaFin() : ?DateTimeImmutable
    {
        return $this->fechaFin;
    }

    public function getNumhor() : ?string
    {
        return $this->numhor;
    }

    public function getDescripcion() : ?string
    {
        return $this->descripcion;
    }

    public function getDescripcionCorta() : ?string
    {
        return $this->descripcionCorta;
    }

}
