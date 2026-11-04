<?php

namespace Backoffice\Application\UseCase\Periodo\Open;

class OpenPeriodoCommand
{
    /** @var int */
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
