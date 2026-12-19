<?php

namespace Backoffice\Application\UseCase\Tasa\ImportFromUxxi;

class ImportTasasFromUxxiCommand
{
    /** @var string */ 
    private $anyoAcademico;
    /** @var string */ 
    private $cursoCodigo;
    /** @var string[] */
    private $selectionIds;
    /** @var string */
    private $conceptoPresupuesto;
    /** @var string */
    private $ambitoPresupuesto;
    /** @var TasaImportPage */
    private $pagination;
    
    public function __construct(
        string $anyoAcademico,
        string $cursoCodigo,
        array $selectionIds,
        string $conceptoPresupuesto,
        string $ambitoPresupuesto,
        ?TasaImportPage $pagination = null
    ) {
        $this->anyoAcademico = trim($anyoAcademico);
        $this->cursoCodigo = trim($cursoCodigo);
        $this->selectionIds = array_values(array_unique(array_map('strval', $selectionIds)));
        $this->conceptoPresupuesto = trim($conceptoPresupuesto);
        $this->ambitoPresupuesto = trim($ambitoPresupuesto);
        $this->pagination = $pagination ?: new TasaImportPage();
    }
    public function getAnyoAcademico(): string
    {
        return $this->anyoAcademico;
    }
    public function getCursoCodigo(): string
    {
        return $this->cursoCodigo;
    }
    public function getSelectionIds(): array
    {
        return $this->selectionIds;
    }
    public function getConceptoPresupuesto(): string
    {
        return $this->conceptoPresupuesto;
    }
    public function getAmbitoPresupuesto(): string
    {
        return $this->ambitoPresupuesto;
    }
    public function getPagination(): TasaImportPage { return $this->pagination; }
}
