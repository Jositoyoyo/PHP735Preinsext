<?php

namespace Backoffice\Application\UseCase\Curso\Listing;

class CursoListCriteria
{
    /** @var string */
    private $anyoAcademico;

    public function __construct(string $anyoAcademico)
    {
        $this->anyoAcademico = $anyoAcademico;
    }

    public function getAnyoAcademico(): string
    {
        return $this->anyoAcademico;
    }
}
