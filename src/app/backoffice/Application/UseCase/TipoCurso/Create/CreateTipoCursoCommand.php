<?php

namespace Backoffice\Application\UseCase\TipoCurso\Create;

use Symfony\Component\Validator\Constraints as Assert;

/** @phpstan-consistent-constructor */
class CreateTipoCursoCommand
{
    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tipos_curso.messages.codalf_required")
     */
    public $codalf;

    /**
     * @var string|null
     *
     * @Assert\NotBlank(message="backoffice.tipos_curso.messages.nomes_required")
     */
    public $nomes;

    /** @var string|null */
    public $nomen;

    /** @var string|null */
    public $desces;

    /** @var string|null */
    public $descen;

    /** @var bool */
    public $activo = false;

    /** @var string|null */
    public $tipoCodalf;

    public function __construct(
        ?string $codalf,
        ?string $nomes,
        ?string $nomen,
        ?string $desces,
        ?string $descen,
        bool $activo,
        ?string $tipoCodalf
    ) {
        $this->codalf = $codalf;
        $this->nomes = $nomes;
        $this->nomen = $nomen;
        $this->desces = $desces;
        $this->descen = $descen;
        $this->activo = $activo;
        $this->tipoCodalf = $tipoCodalf;
    }

    public static function fromArray(array $data): self
    {
        return new static(
            self::stringOrNull($data, 'codalf'),
            self::stringOrNull($data, 'nomes'),
            self::stringOrNull($data, 'nomen'),
            self::stringOrNull($data, 'desces'),
            self::stringOrNull($data, 'descen'),
            !empty($data['activo']),
            self::stringOrNull($data, 'tipo_codalf')
        );
    }

    public function normalize(): void
    {
        $this->codalf = self::trimOrNull($this->codalf);
        $this->nomes = self::trimOrNull($this->nomes);
        $this->nomen = self::trimOrNull($this->nomen);
        $this->desces = self::trimOrNull($this->desces);
        $this->descen = self::trimOrNull($this->descen);
        $this->tipoCodalf = self::trimOrNull($this->tipoCodalf);
    }

    protected static function stringOrNull(array $data, string $key): ?string
    {
        return self::trimOrNull(isset($data[$key]) ? (string) $data[$key] : null);
    }

    protected static function trimOrNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
