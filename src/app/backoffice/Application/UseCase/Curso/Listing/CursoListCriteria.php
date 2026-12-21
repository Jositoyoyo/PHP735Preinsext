<?php

namespace Backoffice\Application\UseCase\Curso\Listing;

class CursoListCriteria
{
    /** @var string */
    private $anyoAcademico;
    /** @var string */
    private $codigo;
    /** @var string */
    private $nombre;
    /** @var string */
    private $tipoCurso;
    /** @var string */
    private $semanas;
    /** @var string */
    private $mes;
    /** @var string */
    private $fechaInicio;
    /** @var string */
    private $fechaFin;
    /** @var string */
    private $estado;

    private function __construct(string $anyoAcademico, array $filters = [])
    {
        $this->anyoAcademico = $anyoAcademico;
        $this->codigo = $this->stringFromArray($filters, 'codigo');
        $this->nombre = $this->stringFromArray($filters, 'nombre');
        $this->tipoCurso = $this->stringFromArray($filters, 'tipo_curso');
        $this->semanas = $this->stringFromArray($filters, 'semanas');
        $this->mes = $this->stringFromArray($filters, 'mes');
        $this->fechaInicio = $this->stringFromArray($filters, 'fecha_inicio');
        $this->fechaFin = $this->stringFromArray($filters, 'fecha_fin');
        $this->estado = $this->stringFromArray($filters, 'estado');
    }

    public static function fromArray(array $data, ?string $defaultAnyoAcademico): self
    {
        return new self((string) $defaultAnyoAcademico, $data);
    }

    public function getAnyoAcademico(): string { return $this->anyoAcademico; }
    public function getCodigo(): ?string { return self::nullableString($this->codigo); }
    public function getNombre(): ?string { return self::nullableString($this->nombre); }
    public function getTipoCurso(): ?string { return self::nullableString($this->tipoCurso); }
    public function getSemanas(): ?string { return self::nullableString($this->semanas); }
    public function getMes(): ?string { return self::nullableString($this->mes); }
    public function getFechaInicio(): ?string { return self::nullableString($this->fechaInicio); }
    public function getFechaFin(): ?string { return self::nullableString($this->fechaFin); }
    public function getEstado(): ?string { return self::nullableString($this->estado); }

    public function get(string $field): string
    {
        return $this->getFilters()[$field] ?? '';
    }

    public function getFilters(): array
    {
        return [
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'tipo_curso' => $this->tipoCurso,
            'semanas' => $this->semanas,
            'mes' => $this->mes,
            'fecha_inicio' => $this->fechaInicio,
            'fecha_fin' => $this->fechaFin,
            'estado' => $this->estado,
        ];
    }

    private function stringFromArray(array $data, string $key): string
    {
        $value = $data[$key] ?? '';
        if (!is_string($value)) {
            return '';
        }
        return trim($value);
    }

    private static function nullableString(string $value): ?string
    {
        return $value === '' ? null : $value;
    }
}
