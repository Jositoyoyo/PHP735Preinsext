<?php

namespace Backoffice\Application\UseCase\Curso\Listing;

class CursoListCriteria
{
    /** @var string */
    private $anyoAcademico;
    /** @var array */
    private $filters;
    /** @var array */
    private $errors = [];

    public function __construct(string $anyoAcademico, array $filters = [])
    {
        $this->anyoAcademico = $anyoAcademico;
        $this->filters = [];
        foreach (['codigo', 'nombre', 'tipo_curso', 'semanas', 'mes', 'fecha_inicio', 'fecha_fin', 'estado'] as $field) {
            $value = $filters[$field] ?? '';
            if (!is_string($value)) {
                $this->errors[$field] = 'backoffice.cursos.filters.invalid';
                $value = '';
            }
            $this->filters[$field] = trim($value);
        }
        foreach (['tipo_curso', 'semanas', 'mes'] as $field) {
            if ($this->filters[$field] !== '' && !preg_match('/^[0-9]+$/D', $this->filters[$field])) {
                $this->errors[$field] = 'backoffice.cursos.filters.invalid';
            }
        }
        if ($this->filters['estado'] !== '' && !in_array($this->filters['estado'], ['S', 'N'], true)) {
            $this->errors['estado'] = 'backoffice.cursos.filters.invalid';
        }
        foreach (['fecha_inicio', 'fecha_fin'] as $field) {
            $value = $this->filters[$field];
            if ($value !== '' && (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $parts)
                || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]))) {
                $this->errors[$field] = 'backoffice.cursos.filters.invalid_date';
            }
        }
        if (!$this->errors && $this->filters['fecha_inicio'] !== '' && $this->filters['fecha_fin'] !== ''
            && $this->filters['fecha_inicio'] > $this->filters['fecha_fin']) {
            $this->errors['fecha_fin'] = 'backoffice.cursos.filters.invalid_range';
        }
    }

    public function getAnyoAcademico(): string
    {
        return $this->anyoAcademico;
    }

    public function get(string $field): string { return $this->filters[$field] ?? ''; }
    public function getFilters(): array { return $this->filters; }
    public function getErrors(): array { return $this->errors; }
}
