<?php

namespace Backoffice\Application\UseCase\TipoCurso\Listing;

class TipoCursoListCriteria
{
    /** @var bool */
    private $onlyActive;

    public function __construct(bool $onlyActive = false)
    {
        $this->onlyActive = $onlyActive;
    }

    public function onlyActive(): bool
    {
        return $this->onlyActive;
    }
}
