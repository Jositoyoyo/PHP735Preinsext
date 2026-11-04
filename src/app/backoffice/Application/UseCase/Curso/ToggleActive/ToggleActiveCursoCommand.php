<?php

namespace Backoffice\Application\UseCase\Curso\ToggleActive;

class ToggleActiveCursoCommand
{
    /** @var string */
    private $codnum;

    /** @var string */
    private $action;

    public function __construct(string $codnum, string $action)
    {
        $this->codnum = $codnum;
        $this->action = $action;
    }

    public function getCodnum(): string
    {
        return $this->codnum;
    }

    public function getAction(): string
    {
        return $this->action;
    }
}
