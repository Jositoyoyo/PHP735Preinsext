<?php

namespace Backoffice\Application\UseCase\Tasa\Create;

use Symfony\Component\Validator\Constraints as Assert;

class CreateTasaCommand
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
        ?string $cursoCodigo = null,
        ?string $anyoAcademico = null,
        ?string $descripcion = null,
        ?string $importe = null,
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
            self::stringOrNull($data, 'cursoCodigo', 'curso_codigo'),
            self::stringOrNull($data, 'anyoAcademico', 'anyo_academico'),
            self::stringOrNull($data, 'descripcion'),
            self::stringOrNull($data, 'importe'),
            self::stringOrNull($data, 'descripcionIngles', 'descripcion_ingles'),
            self::stringOrNull($data, 'conceptoPresupuesto', 'concepto_presupuesto'),
            self::stringOrNull($data, 'ambitoPresupuesto', 'ambito_presupuesto')
        );
    }

    public function normalize(): void
    {
        $this->cursoCodigo = self::trimOrNull($this->cursoCodigo);
        $this->anyoAcademico = self::trimOrNull($this->anyoAcademico);
        $this->descripcion = self::trimOrNull($this->descripcion);
        $this->importe = self::trimOrNull($this->importe);
        $this->descripcionIngles = self::trimOrNull($this->descripcionIngles);
        $this->conceptoPresupuesto = self::trimOrNull($this->conceptoPresupuesto);
        $this->ambitoPresupuesto = self::trimOrNull($this->ambitoPresupuesto);
    }

    private static function stringOrNull(array $data, string $key, ?string $legacyKey = null): ?string
    {
        if (array_key_exists($key, $data)) {
            return self::trimOrNull((string) $data[$key]);
        }

        return self::trimOrNull(
            $legacyKey !== null && isset($data[$legacyKey])
                ? (string) $data[$legacyKey]
                : null
        );
    }

    private static function trimOrNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
