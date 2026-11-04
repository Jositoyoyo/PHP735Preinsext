<?php

namespace Backoffice\Domain\Entity\Tasa;

use Backoffice\Domain\Exception\InvalidTasaException;

class Tasa
{
    /** @var string|null */
    private $id;
    /** @var string|null */
    private $uxxiId;
    /** @var string */
    private $cursoCodigo;
    /** @var string */
    private $anyoAcademico;
    /** @var string */
    private $descripcion;
    /** @var string|null */
    private $descripcionIngles;
    /** @var string */
    private $importe;
    /** @var string */
    private $origen;
    /** @var \DateTimeInterface|null */
    private $fechaImportacion;
    /** @var \DateTimeInterface */
    private $fechaCreacion;
    /** @var \DateTimeInterface */
    private $fechaActualizacion;
    /** @var string|null */
    private $conceptoPresupuesto;
    /** @var string|null */
    private $ambitoPresupuesto;

    private function __construct(
        ?string $id,
        ?string $uxxiId,
        string $cursoCodigo,
        string $anyoAcademico,
        string $descripcion,
        ?string $descripcionIngles,
        string $importe,
        string $origen,
        ?\DateTimeInterface $fechaImportacion,
        \DateTimeInterface $fechaCreacion,
        \DateTimeInterface $fechaActualizacion,
        ?string $conceptoPresupuesto,
        ?string $ambitoPresupuesto
    ) {
        $this->id = $id;
        $this->uxxiId = self::nullableCode($uxxiId);
        $this->cursoCodigo = self::required($cursoCodigo, 'curso_codigo', 4);
        $this->anyoAcademico = self::academicYear($anyoAcademico);
        $this->descripcion = self::required($descripcion, 'descripcion', 75);
        $this->descripcionIngles = self::optionalText(
            $descripcionIngles,
            'descripcion_ingles',
            75
        );
        $this->importe = self::normalizeAmount($importe);
        $this->origen = self::origin($origen);
        $this->fechaImportacion = $fechaImportacion;
        $this->fechaCreacion = $fechaCreacion;
        $this->fechaActualizacion = $fechaActualizacion;
        $this->setBudgetClassification($conceptoPresupuesto, $ambitoPresupuesto);
        $this->assertOriginInvariants();
    }

    public static function manual(
        string $cursoCodigo,
        string $anyoAcademico,
        string $descripcion,
        string $importe,
        ?string $descripcionIngles = null,
        ?\DateTimeInterface $now = null,
        ?string $conceptoPresupuesto = null,
        ?string $ambitoPresupuesto = null
    ): self {
        $now = $now ?: new \DateTimeImmutable();

        return new self(
            null,
            null,
            $cursoCodigo,
            $anyoAcademico,
            $descripcion,
            $descripcionIngles,
            $importe,
            TasaOrigin::MANUAL,
            null,
            $now,
            $now,
            $conceptoPresupuesto,
            $ambitoPresupuesto
        );
    }

    public static function imported(
        string $uxxiId,
        string $cursoCodigo,
        string $anyoAcademico,
        string $descripcion,
        string $importe,
        ?string $descripcionIngles = null,
        ?\DateTimeInterface $now = null
    ): self {
        $now = $now ?: new \DateTimeImmutable();

        return new self(
            null,
            $uxxiId,
            $cursoCodigo,
            $anyoAcademico,
            $descripcion,
            $descripcionIngles,
            $importe,
            TasaOrigin::UXXI,
            $now,
            $now,
            $now,
            null,
            null
        );
    }

    public static function reconstitute(
        string $id,
        ?string $uxxiId,
        string $cursoCodigo,
        string $anyoAcademico,
        string $descripcion,
        ?string $descripcionIngles,
        string $importe,
        string $origen,
        ?\DateTimeInterface $fechaImportacion,
        \DateTimeInterface $fechaCreacion,
        \DateTimeInterface $fechaActualizacion,
        ?string $conceptoPresupuesto = null,
        ?string $ambitoPresupuesto = null
    ): self {
        if ($id <= 0) {
            throw new InvalidTasaException('backoffice.tasas.messages.not_found');
        }

        return new self(
            $id,
            $uxxiId,
            $cursoCodigo,
            $anyoAcademico,
            $descripcion,
            $descripcionIngles,
            $importe,
            $origen,
            $fechaImportacion,
            $fechaCreacion,
            $fechaActualizacion,
            $conceptoPresupuesto,
            $ambitoPresupuesto
        );
    }

    public function updateManual(
        string $cursoCodigo,
        string $anyoAcademico,
        string $descripcion,
        string $importe,
        ?string $descripcionIngles,
        ?\DateTimeInterface $now = null
    ): void {
        if ($this->origen !== TasaOrigin::MANUAL) {
            throw new InvalidTasaException('backoffice.tasas.messages.origin_read_only');
        }

        $this->cursoCodigo = self::required($cursoCodigo, 'curso_codigo', 4);
        $this->anyoAcademico = self::academicYear($anyoAcademico);
        $this->updateSynchronizedFields($descripcion, $descripcionIngles, $importe);
        $this->fechaActualizacion = $now ?: new \DateTimeImmutable();
    }

    public function updateImportedEditableFields(
        string $descripcion,
        string $importe,
        ?string $descripcionIngles,
        ?\DateTimeInterface $now = null
    ): void {
        if ($this->origen !== TasaOrigin::UXXI) {
            throw new InvalidTasaException('backoffice.tasas.messages.origin_invalid');
        }

        $this->updateSynchronizedFields($descripcion, $descripcionIngles, $importe);
        $this->fechaActualizacion = $now ?: new \DateTimeImmutable();
    }

    public function classifyForBudget(
        ?string $conceptoPresupuesto,
        ?string $ambitoPresupuesto,
        ?\DateTimeInterface $now = null
    ): bool {
        $conceptoPresupuesto = self::nullableCode($conceptoPresupuesto);
        $ambitoPresupuesto = self::nullableCode($ambitoPresupuesto);
        $this->assertBudgetClassification($conceptoPresupuesto, $ambitoPresupuesto);

        if ($this->conceptoPresupuesto === $conceptoPresupuesto
            && $this->ambitoPresupuesto === $ambitoPresupuesto) {
            return false;
        }

        $this->conceptoPresupuesto = $conceptoPresupuesto;
        $this->ambitoPresupuesto = $ambitoPresupuesto;
        $this->fechaActualizacion = $now ?: new \DateTimeImmutable();

        return true;
    }

    public function synchronize(
        string $descripcion,
        string $importe,
        ?string $descripcionIngles,
        \DateTimeInterface $now
    ): bool {
        if ($this->origen !== TasaOrigin::UXXI) {
            throw new InvalidTasaException('backoffice.tasas.messages.origin_invalid');
        }

        $descripcion = self::required($descripcion, 'descripcion', 75);
        $descripcionIngles = self::optionalText(
            $descripcionIngles,
            'descripcion_ingles',
            75
        );
        $importe = self::normalizeAmount($importe);

        if ($this->descripcion === $descripcion
            && $this->descripcionIngles === $descripcionIngles
            && $this->importe === $importe) {
            return false;
        }

        $this->descripcion = $descripcion;
        $this->descripcionIngles = $descripcionIngles;
        $this->importe = $importe;
        $this->fechaImportacion = $now;
        $this->fechaActualizacion = $now;

        return true;
    }

    public static function normalizeAmount(string $amount): string
    {
        $amount = str_replace(',', '.', trim($amount));
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $amount)) {
            throw new InvalidTasaException('backoffice.tasas.messages.importe_invalid');
        }

        list($integer, $decimal) = array_pad(explode('.', $amount, 2), 2, '');
        $integer = ltrim($integer, '0');
        $integer = $integer === '' ? '0' : $integer;
        if (strlen($integer) > 10) {
            throw new InvalidTasaException('backoffice.tasas.messages.importe_invalid');
        }

        return $integer . '.' . str_pad($decimal, 2, '0');
    }

    private function updateSynchronizedFields(
        string $descripcion,
        ?string $descripcionIngles,
        string $importe
    ): void {
        $this->descripcion = self::required($descripcion, 'descripcion', 75);
        $this->descripcionIngles = self::optionalText(
            $descripcionIngles,
            'descripcion_ingles',
            75
        );
        $this->importe = self::normalizeAmount($importe);
    }

    private static function required(string $value, string $field, int $maxLength): string
    {
        $value = trim($value);
        if ($value === '' || strlen($value) > $maxLength) {
            throw new InvalidTasaException('backoffice.tasas.messages.' . $field . '_invalid');
        }

        return $value;
    }

    private static function optionalText(
        ?string $value,
        string $field,
        int $maxLength
    ): ?string {
        $value = self::nullableCode($value);
        if ($value !== null && strlen($value) > $maxLength) {
            throw new InvalidTasaException('backoffice.tasas.messages.' . $field . '_invalid');
        }

        return $value;
    }

    private static function nullableCode(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }

    private static function academicYear(string $value): string
    {
        $value = trim($value);
        if (!preg_match('/^\d{4}-\d{2}$/', $value)) {
            throw new InvalidTasaException('backoffice.tasas.messages.anyo_academico_invalid');
        }

        return $value;
    }

    private static function origin(string $origin): string
    {
        if (!TasaOrigin::isValid($origin)) {
            throw new InvalidTasaException('backoffice.tasas.messages.origin_invalid');
        }

        return $origin;
    }

    private function assertOriginInvariants(): void
    {
        if ($this->origen === TasaOrigin::MANUAL
            && ($this->uxxiId !== null || $this->fechaImportacion !== null)) {
            throw new InvalidTasaException('backoffice.tasas.messages.integration_data_invalid');
        }

        if ($this->origen === TasaOrigin::UXXI
            && ($this->uxxiId === null || $this->fechaImportacion === null)) {
            throw new InvalidTasaException('backoffice.tasas.messages.integration_data_invalid');
        }
    }

    private function setBudgetClassification(?string $concepto, ?string $ambito): void
    {
        $concepto = self::nullableCode($concepto);
        $ambito = self::nullableCode($ambito);
        $this->assertBudgetClassification($concepto, $ambito);
        $this->conceptoPresupuesto = $concepto;
        $this->ambitoPresupuesto = $ambito;
    }

    private function assertBudgetClassification(?string $concepto, ?string $ambito): void
    {
        if (($concepto === null) !== ($ambito === null)) {
            throw new InvalidTasaException(
                'backoffice.tasas.messages.budget_metadata_invalid'
            );
        }
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getUxxiId(): ?string
    {
        return $this->uxxiId;
    }

    public function getCursoCodigo(): string
    {
        return $this->cursoCodigo;
    }

    public function getAnyoAcademico(): string
    {
        return $this->anyoAcademico;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getDescripcionIngles(): ?string
    {
        return $this->descripcionIngles;
    }

    public function getImporte(): string
    {
        return $this->importe;
    }

    public function getOrigen(): string
    {
        return $this->origen;
    }

    public function getFechaImportacion(): ?\DateTimeInterface
    {
        return $this->fechaImportacion;
    }

    public function getFechaCreacion(): \DateTimeInterface
    {
        return $this->fechaCreacion;
    }

    public function getFechaActualizacion(): \DateTimeInterface
    {
        return $this->fechaActualizacion;
    }

    public function getConceptoPresupuesto(): ?string
    {
        return $this->conceptoPresupuesto;
    }

    public function getAmbitoPresupuesto(): ?string
    {
        return $this->ambitoPresupuesto;
    }
}
