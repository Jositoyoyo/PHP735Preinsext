<?php

namespace Backoffice\Application\UseCase\TipoCurso\Create;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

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

    /** @var string|null @Assert\NotBlank(message="backoffice.tipos_curso.messages.nomen_required") */
    public $nomen;

    /** @var string|null @Assert\NotBlank(message="backoffice.tipos_curso.messages.desces_required") */
    public $desces;

    /** @var string|null @Assert\NotBlank(message="backoffice.tipos_curso.messages.descen_required") */
    public $descen;

    /** @var bool */
    public $activo = false;

    /** @var string|null @Assert\NotBlank(message="backoffice.tipos_curso.messages.tipo_required") */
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

    /** @Assert\Callback */
    public function validateByteLengths(ExecutionContextInterface $context): void
    {
        foreach (['codalf' => 4, 'nomes' => 40, 'nomen' => 40, 'desces' => 100, 'descen' => 100] as $field => $limit) {
            if ($this->{$field} !== null && strlen($this->{$field}) > $limit) {
                $context->buildViolation('backoffice.tipos_curso.messages.' . $field . '_too_long')
                    ->atPath($field)
                    ->addViolation();
            }
        }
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
