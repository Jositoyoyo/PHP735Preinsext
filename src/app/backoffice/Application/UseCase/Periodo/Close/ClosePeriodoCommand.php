<?php

namespace Backoffice\Application\UseCase\Periodo\Close;

class ClosePeriodoCommand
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
