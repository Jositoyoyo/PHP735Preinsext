<?php

namespace Backoffice\Application\UseCase\Solicitud\Criteria;

class SolicitudListCriteria
{
    
    private const DEFAULT_LIMIT = 1000;
    private const ALLOWED_LIMITS = [50, 100, 500, 1000];

    /** @var string|null */
    private $anyoAcademico;

    /** @var string|null */
    private $idEstado;

    /** @var string|null */
    private $cursoCodnum;

    /** @var string|null */
    private $texto;

    /** @var string|null */
    private $tipodoc;

    /** @var string|null */
    private $numdoc;

    /** @var \DateTimeInterface|null */
    private $fechaDesde;

    /** @var \DateTimeInterface|null */
    private $fechaHasta;

    /** @var int */
    private $page;

    /** @var int */
    private $limit;

    public function __construct(
        ?string $anyoAcademico,
        ?string $idEstado,
        ?string $texto,
        ?string $tipodoc,
        ?string $numdoc,
        ?\DateTimeInterface $fechaDesde,
        ?\DateTimeInterface $fechaHasta,
        int $page,
        int $limit,
        ?string $cursoCodnum = null
    ) {
        $this->anyoAcademico = self::nullableString($anyoAcademico);
        $this->idEstado = self::nullableString($idEstado);
        $this->cursoCodnum = self::nullableString($cursoCodnum);
        $this->texto = self::nullableString($texto);
        $this->tipodoc = self::nullableString($tipodoc);
        $this->numdoc = self::nullableString($numdoc);
        $this->fechaDesde = $fechaDesde;
        $this->fechaHasta = $fechaHasta;
        $this->page = max(1, $page);
        $this->limit = self::normalizeLimit($limit);
    }

    public static function fromArray(array $data, ?string $defaultAnyoAcademico = null): self
    {
        return new self(
            self::stringFromArray($data, 'any_anyaca', $defaultAnyoAcademico),
            self::stringFromArray($data, 'id_estado'),
            self::stringFromArray($data, 'texto'),
            self::stringFromArray($data, 'tipodoc'),
            self::stringFromArray($data, 'numdoc'),
            self::dateFromArray($data, 'fecha_desde'),
            self::dateFromArray($data, 'fecha_hasta'),
            self::intFromArray($data, 'page', 1),
            self::intFromArray($data, 'limit', self::DEFAULT_LIMIT),
            self::stringFromArray($data, 'curso_codnum')
        );
    }

    public function getAnyoAcademico(): ?string { return $this->anyoAcademico; }
    public function getIdEstado(): ?string { return $this->idEstado; }
    public function getCursoCodnum(): ?string { return $this->cursoCodnum; }
    public function getTexto(): ?string { return $this->texto; }
    public function getTipodoc(): ?string { return $this->tipodoc; }
    public function getNumdoc(): ?string { return $this->numdoc; }
    public function getFechaDesde(): ?\DateTimeInterface { return $this->fechaDesde; }
    public function getFechaHasta(): ?\DateTimeInterface { return $this->fechaHasta; }
    public function getPage(): int { return $this->page; }
    public function getLimit(): int { return $this->limit; }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }

    public function hasActiveFilters(): bool
    {
        return $this->idEstado !== null
            || $this->cursoCodnum !== null
            || $this->texto !== null
            || $this->tipodoc !== null
            || $this->numdoc !== null
            || $this->fechaDesde !== null
            || $this->fechaHasta !== null;
    }

    private static function nullableString(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private static function stringFromArray(array $data, string $key, ?string $default = null): ?string
    {
        if (!array_key_exists($key, $data)) {
            return $default;
        }

        return self::nullableString((string) $data[$key]);
    }

    private static function intFromArray(array $data, string $key, int $default): int
    {
        if (!array_key_exists($key, $data)) {
            return $default;
        }

        return (int) $data[$key];
    }

    private static function normalizeLimit(int $limit): int
    {
        return in_array($limit, self::ALLOWED_LIMITS, true) ? $limit : self::DEFAULT_LIMIT;
    }

    private static function dateFromArray(array $data, string $key): ?\DateTimeInterface
    {
        $value = self::stringFromArray($data, $key);
        if ($value === null) {
            return null;
        }

        $date = \DateTime::createFromFormat('Y-m-d', $value);
        $errors = \DateTime::getLastErrors();

        if (!$date instanceof \DateTimeInterface) {
            return null;
        }

        if (is_array($errors) && ((int) $errors['warning_count'] > 0 || (int) $errors['error_count'] > 0)) {
            return null;
        }

        return $date;
    }
}
