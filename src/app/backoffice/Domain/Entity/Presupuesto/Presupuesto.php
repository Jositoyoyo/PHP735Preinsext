<?php

namespace Backoffice\Domain\Entity\Presupuesto;

use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Domain\ValueObject\Decimal;

class Presupuesto
{
    /** @var string|null */
    private $id;
    /** @var string */
    private $solicitudId;
    /** @var string|null */
    private $numero;
    /** @var string */
    private $version;
    /** @var string */
    private $estado;
    /** @var string */
    private $moneda;
    /** @var string */
    private $anyoAcademico;
    /** @var string */
    private $destinatarioNombre;
    /** @var string */
    private $destinatarioEmail;
    /** @var string */
    private $idioma;
    /** @var string|null */
    private $cursoCodigo;
    /** @var string|null */
    private $cursoNombre;
    /** @var string|null */
    private $tipoCursoCodigo;
    /** @var \DateTimeInterface|null */
    private $fechaInicioCurso;
    /** @var \DateTimeInterface|null */
    private $fechaFinCurso;
    /** @var string|null */
    private $alojamientoTipo;
    /** @var \DateTimeInterface|null */
    private $fechaEntradaAlojamiento;
    /** @var \DateTimeInterface|null */
    private $fechaSalidaAlojamiento;
    /** @var string|null */
    private $noches;
    /** @var string|null */
    private $observaciones;
    /** @var string */
    private $subtotal;
    /** @var string */
    private $descuentos;
    /** @var string */
    private $total;
    /** @var string */
    private $rowVersion;
    /** @var string */
    private $creadoPor;
    /** @var string|null */
    private $actualizadoPor;
    /** @var string|null */
    private $emitidoPor;
    /** @var string|null */
    private $enviadoPor;
    /** @var \DateTimeInterface */
    private $fechaCreacion;
    /** @var \DateTimeInterface */
    private $fechaActualizacion;
    /** @var \DateTimeInterface|null */
    private $fechaEmision;
    /** @var \DateTimeInterface|null */
    private $fechaEnvio;
    /** @var PresupuestoLinea[] */
    private $lineas;

    private function __construct(
        ?string $id,
        ?string $solicitudId,
        ?string $numero,
        ?string $version,
        ?string $estado,
        ?string $moneda,
        ?string $anyoAcademico,
        ?string $destinatarioNombre,
        ?string $destinatarioEmail,
        ?string $idioma,
        ?string $cursoCodigo,
        ?string $cursoNombre,
        ?string $tipoCursoCodigo,
        ?\DateTimeInterface $fechaInicioCurso,
        ?\DateTimeInterface $fechaFinCurso,
        ?string $alojamientoTipo,
        ?\DateTimeInterface $fechaEntradaAlojamiento,
        ?\DateTimeInterface $fechaSalidaAlojamiento,
        ?string $noches,
        ?string $observaciones,
        ?string $rowVersion,
        ?string $creadoPor,
        ?string $actualizadoPor,
        ?string $emitidoPor,
        ?string $enviadoPor,
        ?\DateTimeInterface $fechaCreacion,
        ?\DateTimeInterface $fechaActualizacion,
        ?\DateTimeInterface $fechaEmision,
        ?\DateTimeInterface $fechaEnvio,
        ?array $lineas
    ) {
        $this->id = $id;
        $this->solicitudId = trim($solicitudId);
        $this->numero = self::nullable($numero);
        $this->version = trim($version);
        $this->estado = $estado;
        $this->moneda = $moneda;
        $this->anyoAcademico = trim($anyoAcademico);
        $this->destinatarioNombre = trim($destinatarioNombre);
        $this->destinatarioEmail = trim($destinatarioEmail);
        $this->idioma = in_array($idioma, ['es', 'en'], true) ? $idioma : 'es';
        $this->cursoCodigo = self::nullable($cursoCodigo);
        $this->cursoNombre = self::nullable($cursoNombre);
        $this->tipoCursoCodigo = self::nullable($tipoCursoCodigo);
        $this->fechaInicioCurso = $fechaInicioCurso;
        $this->fechaFinCurso = $fechaFinCurso;
        $this->alojamientoTipo = self::nullable($alojamientoTipo);
        $this->fechaEntradaAlojamiento = $fechaEntradaAlojamiento;
        $this->fechaSalidaAlojamiento = $fechaSalidaAlojamiento;
        $this->noches = self::nullableNumeric($noches);
        $this->observaciones = self::nullable($observaciones);
        $this->rowVersion = trim($rowVersion);
        $this->creadoPor = trim($creadoPor);
        $this->actualizadoPor = self::nullableNumeric($actualizadoPor);
        $this->emitidoPor = self::nullableNumeric($emitidoPor);
        $this->enviadoPor = self::nullableNumeric($enviadoPor);
        $this->fechaCreacion = $fechaCreacion;
        $this->fechaActualizacion = $fechaActualizacion;
        $this->fechaEmision = $fechaEmision;
        $this->fechaEnvio = $fechaEnvio;
        $this->lineas = $lineas;

        $this->assertBaseInvariants();
        $this->recalculateTotals();
    }

    public static function createDraft(
        ?string $solicitudId,
        ?string $anyoAcademico,
        ?string $destinatarioNombre,
        ?string $destinatarioEmail,
        ?string $idioma,
        ?string $cursoCodigo,
        ?string $cursoNombre,
        ?string $tipoCursoCodigo,
        ?\DateTimeInterface $fechaInicioCurso,
        ?\DateTimeInterface $fechaFinCurso,
        ?string $alojamientoTipo,
        ?\DateTimeInterface $fechaEntradaAlojamiento,
        ?\DateTimeInterface $fechaSalidaAlojamiento,
        ?string $noches,
        ?array $lineas,
        ?string $usuarioId,
        ?\DateTimeInterface $now
    ): self {
        return new self(
            null,
            $solicitudId,
            null,
            '1',
            PresupuestoEstado::BORRADOR,
            'EUR',
            $anyoAcademico,
            $destinatarioNombre,
            $destinatarioEmail,
            $idioma,
            $cursoCodigo,
            $cursoNombre,
            $tipoCursoCodigo,
            $fechaInicioCurso,
            $fechaFinCurso,
            $alojamientoTipo,
            $fechaEntradaAlojamiento,
            $fechaSalidaAlojamiento,
            $noches,
            null,
            '1',
            $usuarioId,
            null,
            null,
            null,
            $now,
            $now,
            null,
            null,
            $lineas
        );
    }

    public static function reconstitute(
        string $id,
        string $solicitudId,
        ?string $numero,
        string $version,
        string $estado,
        string $moneda,
        string $anyoAcademico,
        string $destinatarioNombre,
        string $destinatarioEmail,
        string $idioma,
        ?string $cursoCodigo,
        ?string $cursoNombre,
        ?string $tipoCursoCodigo,
        ?\DateTimeInterface $fechaInicioCurso,
        ?\DateTimeInterface $fechaFinCurso,
        ?string $alojamientoTipo,
        ?\DateTimeInterface $fechaEntradaAlojamiento,
        ?\DateTimeInterface $fechaSalidaAlojamiento,
        ?string $noches,
        ?string $observaciones,
        string $rowVersion,
        string $creadoPor,
        ?string $actualizadoPor,
        ?string $emitidoPor,
        ?string $enviadoPor,
        \DateTimeInterface $fechaCreacion,
        \DateTimeInterface $fechaActualizacion,
        ?\DateTimeInterface $fechaEmision,
        ?\DateTimeInterface $fechaEnvio,
        array $lineas = []
    ): self {
        if ($id <= 0) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.invalid_id'
            );
        }

        return new self(
            $id,
            $solicitudId,
            $numero,
            $version,
            $estado,
            $moneda,
            $anyoAcademico,
            $destinatarioNombre,
            $destinatarioEmail,
            $idioma,
            $cursoCodigo,
            $cursoNombre,
            $tipoCursoCodigo,
            $fechaInicioCurso,
            $fechaFinCurso,
            $alojamientoTipo,
            $fechaEntradaAlojamiento,
            $fechaSalidaAlojamiento,
            $noches,
            $observaciones,
            $rowVersion,
            $creadoPor,
            $actualizadoPor,
            $emitidoPor,
            $enviadoPor,
            $fechaCreacion,
            $fechaActualizacion,
            $fechaEmision,
            $fechaEnvio,
            $lineas
        );
    }

    public function replaceDraft(
        array $lineas,
        string $expectedVersion,
        string $usuarioId,
        \DateTimeInterface $now
    ): void {
        $this->assertEditable($expectedVersion);
        $this->assertSelectableLines($lineas);
        $this->lineas = $lineas;
        $this->actualizadoPor = self::positiveNumeric($usuarioId);
        $this->fechaActualizacion = $now;
        $this->rowVersion = self::increment($this->rowVersion);
        $this->recalculateTotals();
    }

    public function issue(
        string $numero,
        string $expectedVersion,
        string $usuarioId,
        \DateTimeInterface $now
    ): void {
        $this->assertEditable($expectedVersion);
        if (!$this->lineas) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.issue_blocked'
            );
        }
        if (!filter_var($this->destinatarioEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.email_invalid'
            );
        }
        $this->numero = trim($numero);
        $this->estado = PresupuestoEstado::EMITIDO;
        $this->emitidoPor = self::positiveNumeric($usuarioId);
        $this->fechaEmision = $now;
        $this->fechaActualizacion = $now;
        $this->rowVersion = self::increment($this->rowVersion);
    }

    public function cancel(
        string $expectedVersion,
        string $usuarioId,
        \DateTimeInterface $now
    ): void {
        $this->assertEditable($expectedVersion);
        $this->estado = PresupuestoEstado::ANULADO;
        $this->actualizadoPor = self::positiveNumeric($usuarioId);
        $this->fechaActualizacion = $now;
        $this->rowVersion = self::increment($this->rowVersion);
    }

    public function unlock(
        string $expectedVersion,
        string $usuarioId,
        \DateTimeInterface $now
    ): void {
        if ($this->estado !== PresupuestoEstado::EMITIDO) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.unlock_not_allowed'
            );
        }
        if ($expectedVersion !== $this->rowVersion) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.concurrent_change'
            );
        }

        $this->estado = PresupuestoEstado::BORRADOR;
        $this->actualizadoPor = self::positiveNumeric($usuarioId);
        $this->fechaActualizacion = $now;
        $this->rowVersion = self::increment($this->rowVersion);
    }

    public function createRevision(string $usuarioId, \DateTimeInterface $now): self
    {
        
        if (in_array($this->estado, [
            PresupuestoEstado::BORRADOR.
            PresupuestoEstado::EMITIDO], true)) 
        {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.revision_not_allowed'
            );
        }

        $lines = [];
        foreach ($this->lineas as $line) {
            $lines[] = PresupuestoLinea::create(
                $line->getOrden(),
                $line->getTasaId(),
                $line->getDescripcion(),
                $line->getCantidad(),
                $line->getPrecioUnitario(),
                $line->getConceptoPresupuesto()
            );
        }

        return new self(
            null,
            $this->solicitudId,
            $this->numero,
            self::increment($this->version),
            PresupuestoEstado::BORRADOR,
            $this->moneda,
            $this->anyoAcademico,
            $this->destinatarioNombre,
            $this->destinatarioEmail,
            $this->idioma,
            $this->cursoCodigo,
            $this->cursoNombre,
            $this->tipoCursoCodigo,
            $this->fechaInicioCurso,
            $this->fechaFinCurso,
            $this->alojamientoTipo,
            $this->fechaEntradaAlojamiento,
            $this->fechaSalidaAlojamiento,
            $this->noches,
            $this->observaciones,
            '1',
            self::positiveNumeric($usuarioId),
            null,
            null,
            null,
            $now,
            $now,
            null,
            null,
            $lines
        );
    }

    public function markSent(string $usuarioId, \DateTimeInterface $now): void
    {
        if (!in_array($this->estado, [
            PresupuestoEstado::EMITIDO,
            PresupuestoEstado::ERROR_ENVIO,
        ], true)) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.send_not_allowed'
            );
        }
        $this->estado = PresupuestoEstado::ENVIADO;
        $this->enviadoPor = self::positiveNumeric($usuarioId);
        $this->fechaEnvio = $now;
        $this->fechaActualizacion = $now;
        $this->rowVersion = self::increment($this->rowVersion);
    }

    public function markSendError(string $usuarioId, \DateTimeInterface $now): void
    {
        if (!in_array($this->estado, [
            PresupuestoEstado::EMITIDO,
            PresupuestoEstado::ERROR_ENVIO,
        ], true)) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.send_not_allowed'
            );
        }
        $this->estado = PresupuestoEstado::ERROR_ENVIO;
        $this->actualizadoPor = self::positiveNumeric($usuarioId);
        $this->fechaActualizacion = $now;
        $this->rowVersion = self::increment($this->rowVersion);
    }

    private function assertEditable(string $expectedVersion): void
    {
        if ($this->estado !== PresupuestoEstado::BORRADOR) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.not_editable'
            );
        }
        if ($expectedVersion !== $this->rowVersion) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.concurrent_change'
            );
        }
    }

    private function assertBaseInvariants(): void
    {
        if (
            ($this->id !== null && $this->id <= 0)
            || !self::isPositiveInteger($this->solicitudId)
            || !self::isPositiveInteger($this->version)
            || !self::isPositiveInteger($this->rowVersion)
            || !self::isPositiveInteger($this->creadoPor)
            || !PresupuestoEstado::isValid($this->estado)
            || $this->moneda !== 'EUR'
            || preg_match('/^\d{4}-\d{2}$/', $this->anyoAcademico) !== 1
        ) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.invalid'
            );
        }
    }

    private function assertSelectableLines(array $lines): void
    {
        $seen = [];
        foreach ($lines as $line) {
            if (!$line instanceof PresupuestoLinea
                || !$line->hasCompleteRateSnapshot()) {
                throw new InvalidPresupuestoException(
                    'backoffice.presupuestos.messages.rate_required'
                );
            }

            $rateId = $line->getTasaId();
            if ($rateId === null || isset($seen[$rateId])) {
                throw new InvalidPresupuestoException(
                    'backoffice.presupuestos.messages.rate_duplicate'
                );
            }
            $seen[$rateId] = true;
        }
    }

    private function recalculateTotals(): void
    {
        $subtotal = '0.00';
        foreach ($this->lineas as $line) {
            if (!$line instanceof PresupuestoLinea) {
                throw new InvalidPresupuestoException(
                    'backoffice.presupuestos.messages.line_invalid'
                );
            }
            $subtotal = Decimal::add($subtotal, $line->getImporte());
        }
        $this->subtotal = $subtotal;
        $this->descuentos = '0.00';
        $this->total = $subtotal;
    }

    private static function nullable(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private static function nullableNumeric(?string $value): ?string
    {
        $value = self::nullable($value);
        if ($value !== null && preg_match('/^\d+$/', $value) !== 1) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.invalid'
            );
        }

        return $value;
    }

    private static function positiveNumeric(string $value): string
    {
        $value = trim($value);
        if (!self::isPositiveInteger($value)) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.invalid'
            );
        }

        return $value;
    }

    private static function isPositiveInteger(string $value): bool
    {
        return preg_match('/^[1-9]\d*$/', $value) === 1;
    }

    private static function increment(string $value): string
    {
        return (string) ((int) $value + 1);
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function assignId(string $id): void
    {
        if ($this->id !== null || $id <= 0) {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.invalid_id'
            );
        }
        $this->id = $id;
    }

    public function getSolicitudId(): string { return $this->solicitudId; }
    public function getNumero(): ?string { return $this->numero; }
    public function getVersion(): string { return $this->version; }
    public function getEstado(): string { return $this->estado; }
    public function getMoneda(): string { return $this->moneda; }
    public function getAnyoAcademico(): string { return $this->anyoAcademico; }
    public function getDestinatarioNombre(): string { return $this->destinatarioNombre; }
    public function getDestinatarioEmail(): string { return $this->destinatarioEmail; }
    public function getIdioma(): string { return $this->idioma; }
    public function getCursoCodigo(): ?string { return $this->cursoCodigo; }
    public function getCursoNombre(): ?string { return $this->cursoNombre; }
    public function getTipoCursoCodigo(): ?string { return $this->tipoCursoCodigo; }
    public function getFechaInicioCurso(): ?\DateTimeInterface { return $this->fechaInicioCurso; }
    public function getFechaFinCurso(): ?\DateTimeInterface { return $this->fechaFinCurso; }
    public function getAlojamientoTipo(): ?string { return $this->alojamientoTipo; }
    public function getFechaEntradaAlojamiento(): ?\DateTimeInterface
    {
        return $this->fechaEntradaAlojamiento;
    }
    public function getFechaSalidaAlojamiento(): ?\DateTimeInterface
    {
        return $this->fechaSalidaAlojamiento;
    }
    public function getNoches(): ?string { return $this->noches; }
    public function getObservaciones(): ?string { return $this->observaciones; }
    public function getSubtotal(): string { return $this->subtotal; }
    public function getDescuentos(): string { return $this->descuentos; }
    public function getTotal(): string { return $this->total; }
    public function getRowVersion(): string { return $this->rowVersion; }
    public function getCreadoPor(): string { return $this->creadoPor; }
    public function getActualizadoPor(): ?string { return $this->actualizadoPor; }
    public function getEmitidoPor(): ?string { return $this->emitidoPor; }
    public function getEnviadoPor(): ?string { return $this->enviadoPor; }
    public function getFechaCreacion(): \DateTimeInterface { return $this->fechaCreacion; }
    public function getFechaActualizacion(): \DateTimeInterface
    {
        return $this->fechaActualizacion;
    }
    public function getFechaEmision(): ?\DateTimeInterface { return $this->fechaEmision; }
    public function getFechaEnvio(): ?\DateTimeInterface { return $this->fechaEnvio; }
    /** @return PresupuestoLinea[] */
    public function getLineas(): array { return $this->lineas; }

    public function cancelDraft(): void
    {
        if ($this->estado !== PresupuestoEstado::ENVIADO) 
        {
            throw new InvalidPresupuestoException(
                'backoffice.presupuestos.messages.cancel_draft_not_allowed'
            );
        }
        $this->estado = PresupuestoEstado::ANULADO;
    }

}
