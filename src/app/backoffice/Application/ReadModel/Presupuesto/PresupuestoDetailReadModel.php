<?php

namespace Backoffice\Application\ReadModel\Presupuesto;

use Backoffice\Domain\Entity\Presupuesto\Presupuesto;
use Backoffice\Domain\Entity\Presupuesto\PresupuestoPdf;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;

class PresupuestoDetailReadModel
{
    /** @var Presupuesto */
    private $budget;
    /** @var SolicitudDetailReadModel */
    private $solicitudDetail;
    /** @var array */
    private $tasas;
    /** @var array|null */
    private $rateById;
    /** @var PresupuestoPdf|null */
    private $documents;
    /** @var array */
    private $sends;

    public function __construct(
        Presupuesto $budget, 
        SolicitudDetailReadModel $solicitudDetail,
        ?array $tasas = null, 
        ?array $rateById = null, 
        ?PresupuestoPdf $document = null,
        array $sends = []
    )
    {
        $this->budget = $budget;
        $this->solicitudDetail = $solicitudDetail;
        $this->tasas = $tasas;
        $this->rateById = $rateById;
        $this->documents = $document;
        $this->sends = $sends;
    }

    public function getBudget(): Presupuesto
    {
        return $this->budget;
    }

    public function getSolicitudDetail() : SolicitudDetailReadModel
    {
        return $this->solicitudDetail;
    }

    public function getTasas(): ?array
    {
        return $this->tasas;
    }

    public function getRateById(): ?array
    {
        return $this->rateById;
    }

    public function getDocuments(): ?PresupuestoPdf
    {
        return $this->documents;
    }

    public function getSends(): array
    {
        return $this->sends;
    }


}
