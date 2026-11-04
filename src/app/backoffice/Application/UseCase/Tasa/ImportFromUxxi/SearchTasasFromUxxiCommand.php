<?php

namespace Backoffice\Application\UseCase\Tasa\ImportFromUxxi;

class SearchTasasFromUxxiCommand
{
    /** @var string */
    private $anyoAcademico;
    /** @var string */
    private $cursoCodigo;

    public function __construct(string $anyoAcademico, string $cursoCodigo)
    {
        $this->anyoAcademico = trim($anyoAcademico);
        $this->cursoCodigo = trim($cursoCodigo);
    }

    public function getAnyoAcademico(): string { return $this->anyoAcademico; }
    public function getCursoCodigo(): string { return $this->cursoCodigo; }
}
