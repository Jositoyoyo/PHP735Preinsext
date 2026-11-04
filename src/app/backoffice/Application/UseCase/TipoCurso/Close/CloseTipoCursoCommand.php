<?php

namespace Backoffice\Application\UseCase\TipoCurso\Close;

class CloseTipoCursoCommand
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
