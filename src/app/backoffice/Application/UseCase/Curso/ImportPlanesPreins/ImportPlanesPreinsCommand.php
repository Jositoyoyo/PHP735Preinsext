<?php

namespace Backoffice\Application\UseCase\Curso\ImportPlanesPreins;

class ImportPlanesPreinsCommand
{
    /** @var int */
    private $periodoCodnum;

    public function __construct(string $periodoCodnum)
    {
        $this->periodoCodnum = $periodoCodnum;
    }

    public function getPeriodoCodnum(): string
    {
        return $this->periodoCodnum;
    }
}
