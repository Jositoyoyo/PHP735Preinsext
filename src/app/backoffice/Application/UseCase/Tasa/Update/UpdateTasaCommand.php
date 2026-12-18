<?php

namespace Backoffice\Application\UseCase\Tasa\Update;

use Symfony\Component\Validator\Constraints as Assert;

class UpdateTasaCommand
{
    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tasas.messages.curso_codigo_invalid")
     * @Assert\Length(max=4, maxMessage="backoffice.tasas.messages.curso_codigo_invalid")
     */
    public $cursoCodigo;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tasas.messages.anyo_academico_invalid")
     * @Assert\Regex(pattern="/^\d{4}-\d{2}$/", message="backoffice.tasas.messages.anyo_academico_invalid")
     */
    public $anyoAcademico;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tasas.messages.descripcion_invalid")
     * @Assert\Length(max=75, maxMessage="backoffice.tasas.messages.descripcion_invalid")
     */
    public $descripcion;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tasas.messages.importe_invalid")
     * @Assert\Regex(pattern="/^\d{1,10}(?:[.,]\d{1,2})?$/", message="backoffice.tasas.messages.importe_invalid")
     */
    public $importe;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tasas.messages.descripcion_ingles_invalid")
     * @Assert\Length(max=75, maxMessage="backoffice.tasas.messages.descripcion_ingles_invalid")
     */
    public $descripcionIngles;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tasas.messages.import_concept_required")
     * @Assert\Choice(
     *     choices={"MATRICULA","ALOJAMIENTO","DIA_EXTRA","OTRO"},
     *     message="backoffice.tasas.messages.budget_metadata_invalid"
     * )
     */
    public $conceptoPresupuesto;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tasas.messages.import_scope_required")
     * @Assert\Choice(
     *     choices={"CEFE","CUCE","GENERAL"},
     *     message="backoffice.tasas.messages.budget_metadata_invalid"
     * )
     */
    public $ambitoPresupuesto;

    public function __construct(
        string $cursoCodigo,
        string $anyoAcademico,
        string $descripcion,
        string $importe,
        ?string $descripcionIngles = null,
        ?string $conceptoPresupuesto = null,
        ?string $ambitoPresupuesto = null
    ) {
        $this->cursoCodigo = $cursoCodigo;
        $this->anyoAcademico = $anyoAcademico;
        $this->descripcion = $descripcion;
        $this->importe = $importe;
        $this->descripcionIngles = $descripcionIngles;
        $this->conceptoPresupuesto = $conceptoPresupuesto;
        $this->ambitoPresupuesto = $ambitoPresupuesto;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['cursoCodigo'] ?? ''),
            (string) ($data['anyoAcademico'] ?? ''),
            (string) ($data['descripcion'] ?? ''),
            (string) ($data['importe'] ?? ''),
            isset($data['descripcionIngles']) ? (string) $data['descripcionIngles'] : null,
            isset($data['conceptoPresupuesto']) ? (string) $data['conceptoPresupuesto'] : null,
            isset($data['ambitoPresupuesto']) ? (string) $data['ambitoPresupuesto'] : null
        );
    }

    public function normalize(): void
    {
        $this->cursoCodigo = trim($this->cursoCodigo);
        $this->anyoAcademico = trim($this->anyoAcademico);
        $this->descripcion = trim($this->descripcion);
        $this->importe = trim($this->importe);
        $this->descripcionIngles = self::trimOrNull($this->descripcionIngles);
        $this->conceptoPresupuesto = self::trimOrNull($this->conceptoPresupuesto);
        $this->ambitoPresupuesto = self::trimOrNull($this->ambitoPresupuesto);
    }

    private static function trimOrNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
