<?php

namespace Backoffice\Domain\Entity\Periodo;

use Backoffice\Domain\Repository\Periodo\PeriodoTieneTiposCursoException;

class Periodo
{
    /** @var string|null */
    private $codnum;
    /** @var string */
    private $descripcion;
    /** @var \DateTimeInterface */
    private $fechaDesde;
    /** @var \DateTimeInterface */
    private $fechaHasta;
    /** @var string */
    private $anyoAcademico;
    /** @var bool|null */
    private $abierto;

    public function __construct(?string $codnum, string $descripcion, \DateTimeInterface $fechaDesde, \DateTimeInterface $fechaHasta, string $anyoAcademico, ?bool $abierto)
    {
        $this->codnum = $codnum;
        $this->descripcion = $descripcion;
        $this->fechaDesde = clone $fechaDesde;
        $this->fechaHasta = clone $fechaHasta;
        $this->anyoAcademico = $anyoAcademico;
        $this->abierto = $abierto;
    }

    public static function add(string $descripcion, string $fechaDesde, string $fechaHasta, string $anyoAcademico): self
    {
        list($desde, $hasta) = self::validate($descripcion, $fechaDesde, $fechaHasta, $anyoAcademico);
        return new self(null, $descripcion, $desde, $hasta, $anyoAcademico, null);
    }

    public function actualizar(string $descripcion, string $fechaDesde, string $fechaHasta, string $anyoAcademico, bool $tieneTiposCurso): self
    {
        if ($anyoAcademico !== $this->anyoAcademico && $tieneTiposCurso) {
            throw new PeriodoTieneTiposCursoException('Academic year has course types.');
        }
        list($desde, $hasta) = self::validate($descripcion, $fechaDesde, $fechaHasta, $anyoAcademico);
        return new self($this->codnum, $descripcion, $desde, $hasta, $anyoAcademico, $this->abierto);
    }

    private static function validate(string $descripcion, string $fechaDesde, string $fechaHasta, string $anyoAcademico): array
    {
        if (trim($descripcion) === '' || !preg_match('/^\d{4}-\d{2}$/D', $anyoAcademico)) {
            throw new \InvalidArgumentException('Invalid period description or academic year.');
        }
        $desde = \DateTimeImmutable::createFromFormat('!Y-m-d', $fechaDesde);
        $hasta = \DateTimeImmutable::createFromFormat('!Y-m-d', $fechaHasta);
        if (!$desde || !$hasta || $desde->format('Y-m-d') !== $fechaDesde || $hasta->format('Y-m-d') !== $fechaHasta || $desde > $hasta) {
            throw new \InvalidArgumentException('Invalid period dates.');
        }
        return [$desde, $hasta];
    }

    public function getCodnum(): ?string { return $this->codnum; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getFechaDesde(): \DateTimeInterface { return $this->fechaDesde; }
    public function getFechaHasta(): \DateTimeInterface { return $this->fechaHasta; }
    public function getAnyoAcademico(): string { return $this->anyoAcademico; }
    public function isAbierto(): ?bool { return $this->abierto; }
}
