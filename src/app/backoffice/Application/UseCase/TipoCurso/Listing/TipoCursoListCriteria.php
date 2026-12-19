<?php

namespace Backoffice\Application\UseCase\TipoCurso\Listing;

class TipoCursoListCriteria
{
    /** @var bool */
    private $onlyActive;
    /** @var string|null */
    private $anyAnyaca;

    public function __construct(bool $onlyActive = false, ?string $anyAnyaca = null)
    {
        $this->onlyActive = $onlyActive;
        $this->anyAnyaca = $anyAnyaca;
    }

    public function onlyActive(): bool
    {
        return $this->onlyActive;
    }

    public function getAnyAnyaca(): ?string { return $this->anyAnyaca; }
}
