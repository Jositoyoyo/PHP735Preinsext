<?php

namespace Backoffice\Application\UseCase\Curso\Update;

use Symfony\Component\Validator\Constraints as Assert;

class UpdateCursoCommand
{
    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.cursos.messages.codalf_required")
     */
    public $codalf;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $nomes;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $nomen;

    /** @var string|null */
    public $desces;

    /** @var string|null */
    public $descen;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $centro;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.cursos.messages.anyo_required")
     */
    public $anyAnyaca;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $tipoCodalf;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $fechaInicio;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $fechaFin;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") @Assert\Regex(pattern="/^[0-9]+$/D", message="backoffice.cursos.messages.invalid_numhor") */
    public $numhor;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $numSemanas;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") */
    public $mes;

    /** @var string|null @Assert\NotBlank(message="backoffice.cursos.messages.required") @Assert\Regex(pattern="/^[0-9]*[1-9][0-9]*$/D", message="backoffice.cursos.messages.invalid_anio") */
    public $anio;

    public function __construct(
        ?string $codalf,
        ?string $nomes,
        ?string $nomen,
        ?string $desces,
        ?string $descen,
        ?string $centro,
        ?string $anyAnyaca,
        ?string $tipoCodalf,
        ?string $fechaInicio,
        ?string $fechaFin,
        ?string $numhor,
        ?string $numSemanas,
        ?string $mes,
        ?string $anio
    ) {
        $this->codalf = $codalf;
        $this->nomes = $nomes;
        $this->nomen = $nomen;
        $this->desces = $desces;
        $this->descen = $descen;
        $this->centro = $centro;
        $this->anyAnyaca = $anyAnyaca;
        $this->tipoCodalf = $tipoCodalf;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->numhor = $numhor;
        $this->numSemanas = $numSemanas;
        $this->mes = $mes;
        $this->anio = $anio;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            self::stringOrNull($data, 'codalf'),
            self::stringOrNull($data, 'nomes'),
            self::stringOrNull($data, 'nomen'),
            self::stringOrNull($data, 'desces'),
            self::stringOrNull($data, 'descen'),
            self::stringOrNull($data, 'centro'),
            self::stringOrNull($data, 'any_anyaca'),
            self::stringOrNull($data, 'tipo_codalf'),
            self::stringOrNull($data, 'fecha_inicio'),
            self::stringOrNull($data, 'fecha_fin'),
            self::stringOrNull($data, 'numhor'),
            self::stringOrNull($data, 'num_semanas'),
            self::stringOrNull($data, 'mes'),
            self::stringOrNull($data, 'anio')
        );
    }

    public function normalize(): void
    {
        $this->codalf = self::trimOrNull($this->codalf);
        $this->nomes = self::trimOrNull($this->nomes);
        $this->nomen = self::trimOrNull($this->nomen);
        $this->desces = self::trimOrNull($this->desces);
        $this->descen = self::trimOrNull($this->descen);
        $this->centro = self::trimOrNull($this->centro);
        $this->anyAnyaca = self::trimOrNull($this->anyAnyaca);
        $this->tipoCodalf = self::trimOrNull($this->tipoCodalf);
        $this->fechaInicio = self::trimOrNull($this->fechaInicio);
        $this->fechaFin = self::trimOrNull($this->fechaFin);
        $this->numhor = self::trimOrNull($this->numhor);
        $this->numSemanas = self::trimOrNull($this->numSemanas);
        $this->mes = self::trimOrNull($this->mes);
        $this->anio = self::trimOrNull($this->anio);
    }

    private static function stringOrNull(array $data, string $key): ?string
    {
        return self::trimOrNull(isset($data[$key]) ? (string) $data[$key] : null);
    }

    private static function trimOrNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
