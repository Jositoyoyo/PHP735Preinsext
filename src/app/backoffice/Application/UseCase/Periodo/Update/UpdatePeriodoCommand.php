<?php

namespace Backoffice\Application\UseCase\Periodo\Update;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class UpdatePeriodoCommand
{
    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.periodos.messages.descripcion_required")
     */
    public $descripcion;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.periodos.messages.anyo_required")
     * @Assert\Regex(pattern="/^\d{4}-\d{2}$/D", message="backoffice.periodos.messages.anyo_invalid")
     */
    public $anyoAcademico;

    /** @var string|null @Assert\NotBlank(message="backoffice.periodos.messages.fecha_required") */
    public $fechaDesde;

    /** @var string|null @Assert\NotBlank(message="backoffice.periodos.messages.fecha_required") */
    public $fechaHasta;

    public function __construct(?string $descripcion, ?string $anyoAcademico, ?string $fechaDesde, ?string $fechaHasta)
    {
        $this->descripcion = $descripcion;
        $this->anyoAcademico = $anyoAcademico;
        $this->fechaDesde = $fechaDesde;
        $this->fechaHasta = $fechaHasta;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['descripcion']) ? (string) $data['descripcion'] : null,
            isset($data['anyo_academico']) ? (string) $data['anyo_academico'] : null,
            isset($data['fecha_desde']) ? (string) $data['fecha_desde'] : null,
            isset($data['fecha_hasta']) ? (string) $data['fecha_hasta'] : null
        );
    }

    public function normalize(): void
    {
        $this->descripcion = self::trimOrNull($this->descripcion);
        $this->anyoAcademico = self::trimOrNull($this->anyoAcademico);
        $this->fechaDesde = self::trimOrNull($this->fechaDesde);
        $this->fechaHasta = self::trimOrNull($this->fechaHasta);
    }

    /**
     * @Assert\Callback
     */
    public function validateDates(ExecutionContextInterface $context): void
    {
        $validDesde = $this->isValidDate($this->fechaDesde);
        $validHasta = $this->isValidDate($this->fechaHasta);
        if ($this->fechaDesde !== null && !$validDesde) {
            $context->buildViolation('backoffice.periodos.messages.fecha_invalid')->atPath('fechaDesde')->addViolation();
        }
        if ($this->fechaHasta !== null && !$validHasta) {
            $context->buildViolation('backoffice.periodos.messages.fecha_invalid')->atPath('fechaHasta')->addViolation();
        }

        if ($validDesde && $validHasta && (string) $this->fechaDesde > (string) $this->fechaHasta) {
            $context->buildViolation('backoffice.periodos.messages.date_range_invalid')
                ->atPath('fechaDesde')
                ->addViolation();
        }
    }

    private function isValidDate(?string $date): bool
    {
        $parsed = \DateTime::createFromFormat('Y-m-d', (string) $date);

        return $parsed instanceof \DateTime && $parsed->format('Y-m-d') === $date;
    }

    private static function trimOrNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
