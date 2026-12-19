<?php

namespace Backoffice\Application\UseCase\Tasa\ImportFromUxxi;

class SearchTasasFromUxxiCommand
{
    /** @var string */
    private $anyoAcademico;
    /** @var string */
    private $cursoCodigo;
    /** @var TasaImportPage */
    private $pagination;

    public function __construct(string $anyoAcademico, string $cursoCodigo, ?TasaImportPage $pagination = null)
    {
        $this->anyoAcademico = trim($anyoAcademico);
        $this->cursoCodigo = trim($cursoCodigo);
        $this->pagination = $pagination ?: new TasaImportPage();
    }

    public function getAnyoAcademico(): string { return $this->anyoAcademico; }
    public function getCursoCodigo(): string { return $this->cursoCodigo; }
    public function getPagination(): TasaImportPage { return $this->pagination; }
}
