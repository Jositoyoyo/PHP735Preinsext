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

    public function __construct(
        ?string $cursoCodigo,
        ?string $anyoAcademico,
        ?string $descripcion,
        ?string $origen,
        int $page = 1,
        int $limit = 25,
        string $sort = 'id',
        string $direction = 'DESC'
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
            (string) ($data['direction'] ?? 'DESC')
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
}
