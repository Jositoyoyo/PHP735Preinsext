<?php

namespace Backoffice\Application\ReadModel\Tasa;

class UxxiTasaRowReadModel
{
    /** @var string */
    private $uxxiId;
    /** @var string */
    private $cursoCodigo;
    /** @var string */
    private $descripcion;
    /** @var string|null */
    private $descripcionIngles;
    /** @var string */
    private $importe;
    /** @var string */
    private $aceCodigo;
    /** @var string */
    private $cimTipo;
    /** @var string */
    private $cimCodigo;
    /** @var string */
    private $anyoAcademico;

    public function __construct(
        string $uxxiId,
        string $cursoCodigo,
        string $descripcion,
        ?string $descripcionIngles,
        string $importe,
        string $aceCodigo,
        string $cimTipo,
        string $cimCodigo,
        string $anyoAcademico
    ) {
        $this->uxxiId = trim($uxxiId);
        $this->cursoCodigo = trim($cursoCodigo);
        $this->descripcion = trim($descripcion);
        $this->descripcionIngles = self::nullable($descripcionIngles);
        $this->importe = trim($importe);
        $this->aceCodigo = trim($aceCodigo);
        $this->cimTipo = trim($cimTipo);
        $this->cimCodigo = trim($cimCodigo);
        $this->anyoAcademico = trim($anyoAcademico);
    }

    public function getUxxiId(): string { return $this->uxxiId; }
    public function getCursoCodigo(): string { return $this->cursoCodigo; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getDescripcionIngles(): ?string { return $this->descripcionIngles; }
    public function getImporte(): string { return $this->importe; }
    public function getAceCodigo(): string { return $this->aceCodigo; }
    public function getCimTipo(): string { return $this->cimTipo; }
    public function getCimCodigo(): string { return $this->cimCodigo; }
    public function getAnyoAcademico(): string { return $this->anyoAcademico; }

    public function getSelectionId(): string
    {
        return hash('sha256', json_encode([
            $this->uxxiId,
            $this->cursoCodigo,
            $this->anyoAcademico,
        ]));
    }

    private static function nullable(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
