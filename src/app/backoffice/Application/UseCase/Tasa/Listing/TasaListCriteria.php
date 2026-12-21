<?php

namespace Backoffice\Application\UseCase\Tasa\Listing;

class TasaListCriteria
{
    private const ALLOWED_LIMITS = [25, 50, 100];
    private const ALLOWED_SORTS = [
        'id',
        'curso',
        'anyo',
        'descripcion',
        'importe',
        'origen',
        'fecha_importacion',
    ];

    /** @var string|null */
    private $cursoCodigo;
    /** @var string|null */
    private $anyoAcademico;
    /** @var string|null */
    private $descripcion;
    /** @var string|null */
    private $origen;
    /** @var int */
    private $page;
    /** @var int */
    private $limit;
    /** @var string */
    private $sort;
    /** @var string */
    private $direction;
    /** @var string|null */
    private $importeMin;
    /** @var string|null */
    private $importeMax;
    /** @var array */
    private $errors = [];

    public function __construct(
        ?string $cursoCodigo,
        ?string $anyoAcademico,
        ?string $descripcion,
        ?string $origen,
        int $page = 1,
        int $limit = 25,
        string $sort = 'id',
        string $direction = 'DESC',
        ?string $importeMin = null,
        ?string $importeMax = null
    ) {
        $this->cursoCodigo = self::nullable($cursoCodigo);
        $this->anyoAcademico = self::nullable($anyoAcademico);
        $this->descripcion = self::nullable($descripcion);
        $this->origen = self::nullable($origen);
        $this->page = max(1, $page);
        $this->limit = in_array($limit, self::ALLOWED_LIMITS, true) ? $limit : 25;
        $this->sort = in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'id';
        $direction = strtoupper($direction);
        $this->direction = in_array($direction, ['ASC', 'DESC'], true)
            ? $direction
            : 'DESC';
        $this->importeMin = self::nullable($importeMin);
        $this->importeMax = self::nullable($importeMax);
        foreach (['importe_min' => $this->importeMin, 'importe_max' => $this->importeMax] as $field => $amount) {
            if ($amount !== null && !preg_match('/^[0-9]{1,10}(?:[.,][0-9]{1,2})?$/D', $amount)) {
                $this->errors[$field] = 'backoffice.tasas.messages.importe_invalid';
            }
        }
        if (!$this->errors && $this->importeMin !== null && $this->importeMax !== null) {
            $min = self::cents($this->importeMin);
            $max = self::cents($this->importeMax);
            if (strlen($min) > strlen($max) || (strlen($min) === strlen($max) && strcmp($min, $max) > 0)) {
                $this->errors['importe_max'] = 'backoffice.tasas.filters.invalid_range';
            }
        }
    }

    public static function fromArray(array $data, ?string $defaultYear = null): self
    {
        return new self(
            isset($data['curso_codigo']) ? (string) $data['curso_codigo'] : null,
            isset($data['anyo_academico']) ? (string) $data['anyo_academico'] : $defaultYear,
            isset($data['descripcion']) ? (string) $data['descripcion'] : null,
            isset($data['origen']) ? (string) $data['origen'] : null,
            (int) ($data['page'] ?? 1),
            (int) ($data['limit'] ?? 25),
            (string) ($data['sort'] ?? 'id'),
            (string) ($data['direction'] ?? 'DESC'),
            isset($data['importe_min']) ? (is_string($data['importe_min']) ? $data['importe_min'] : '-') : null,
            isset($data['importe_max']) ? (is_string($data['importe_max']) ? $data['importe_max'] : '-') : null
        );
    }

    private static function nullable(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    public function getCursoCodigo(): ?string { return $this->cursoCodigo; }
    public function getAnyoAcademico(): ?string { return $this->anyoAcademico; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getOrigen(): ?string { return $this->origen; }
    public function getPage(): int { return $this->page; }
    public function getLimit(): int { return $this->limit; }
    public function getOffset(): int { return ($this->page - 1) * $this->limit; }
    public function getSort(): string { return $this->sort; }
    public function getDirection(): string { return $this->direction; }
    public function getImporteMin(): ?string { return $this->importeMin; }
    public function getImporteMax(): ?string { return $this->importeMax; }
    public function getErrors(): array { return $this->errors; }
    public function getImporteMinCents(): ?string { return $this->importeMin === null ? null : self::cents($this->importeMin); }
    public function getImporteMaxCents(): ?string { return $this->importeMax === null ? null : self::cents($this->importeMax); }

    private static function cents(string $amount): string
    {
        $parts = explode('.', str_replace(',', '.', $amount), 2);
        return ltrim($parts[0] . str_pad($parts[1] ?? '', 2, '0'), '0') ?: '0';
    }
}
