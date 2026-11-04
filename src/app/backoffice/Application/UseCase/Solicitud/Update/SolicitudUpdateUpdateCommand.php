<?php

namespace Backoffice\Application\UseCase\Solicitud\Update;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class SolicitudUpdateUpdateCommand
{
    /** @var int */
    private $codnum;

    /** @var string|null */
    private $usuario;

    /** @var string|null */
    private $id_estado;

    /** @var string|null */
    private $observaciones;

    /** @var string|null */
    private $motivosDenegacion;

    public function __construct(
        string $codnum,
        ?string $usuario,
        ?string $id_estado,
        ?string $observaciones,
        ?string $motivosDenegacion
    ) {
        $this->codnum = $codnum;
        $this->usuario = $usuario;
        $this->id_estado = $id_estado;
        $this->observaciones = $observaciones;
        $this->motivosDenegacion = $motivosDenegacion;
    }

    public static function fromArray(string $codnum, string $usuario, array $data): self
    {
        return new self(
            $codnum,
            $usuario,
            $data['id_estado'] ?? null,
            $data['observaciones'] ?? null,
            $data['motivos_denegacion'] ?? null
        );
    }

    public function getCodnum(): string { return $this->codnum; }
    public function getUsuario(): ?string { return $this->usuario; }
    public function getIdEstado(): ?string { return $this->id_estado; }
    public function getObservaciones(): ?string { return $this->observaciones; }
    public function getMotivosDenegacion(): ?string { return $this->motivosDenegacion; }

    public function normalize(): void
    {
        $this->usuario = self::trimOrNull($this->usuario);
        $this->id_estado = self::trimOrNull($this->id_estado);
        $this->observaciones = self::trimOrNull($this->observaciones);
        $this->motivosDenegacion = self::trimOrNull($this->motivosDenegacion);
    }

    /**
     * @Assert\Callback
     */
    public function validate(ExecutionContextInterface $context): void
    {
        if ($this->codnum <= 0) {
            $context->buildViolation('app.solicitudes.form.messages.invalid_request')
                ->atPath('codnum')
                ->addViolation();
        }

        if ($this->id_estado === null) {
            $context->buildViolation('app.solicitudes.form.messages.estado_required')
                ->atPath('idEstado')
                ->addViolation();
            return;
        }

        if (strlen($this->id_estado) > 10) {
            $context->buildViolation('app.solicitudes.form.messages.estado_invalid')
                ->atPath('idEstado')
                ->addViolation();
        }

        if ($this->observaciones !== null && strlen($this->observaciones) > 4000) {
            $context->buildViolation('app.solicitudes.form.messages.observaciones_too_long')
                ->atPath('observaciones')
                ->addViolation();
        }

        if ($this->motivosDenegacion !== null && strlen($this->motivosDenegacion) > 500) {
            $context->buildViolation('app.solicitudes.form.messages.motivos_too_long')
                ->atPath('motivosDenegacion')
                ->addViolation();
        }
    }

    private static function trimOrNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
