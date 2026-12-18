<?php

namespace Backoffice\Application\UseCase\TipoCurso\Delete;

class DeleteTipoCursoCommand
{
    /** @var string */
    private $codnum;

    public function __construct(string $codnum)
    {
        $this->codnum = $codnum;
    }

    public function getCodnum(): string
    {
        return $this->codnum;
    }
}
