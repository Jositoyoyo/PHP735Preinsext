<?php

namespace Backoffice\Domain\Repository\TipoCurso;

class DuplicateTipoCursoException extends \RuntimeException
{
    /** @var string */
    private $field;

    public function __construct(string $field, \Throwable $previous)
    {
        parent::__construct('Duplicate course type.', 0, $previous);
        $this->field = $field;
    }

    public function getField(): string
    {
        return $this->field;
    }
}
