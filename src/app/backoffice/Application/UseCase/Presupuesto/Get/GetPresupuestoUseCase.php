<?php

namespace Backoffice\Application\UseCase\Presupuesto\Get;

use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoDocumentRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Presupuesto\PresupuestoEnvioRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Tasa\SelectablePresupuestoTasaRepositoryInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoDetailReadModel;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class GetPresupuestoUseCase//
{

    /** @var PresupuestoRepositoryInterface */
    private $budgets;
    /** @var PresupuestoDocumentRepositoryInterface */
    private $documents;
    /** @var PresupuestoEnvioRepositoryInterface */
    private $sends;
    /** @var SelectablePresupuestoTasaRepositoryInterface */
    private $tasas;
    /** @var SolicitudDetailRepositoryInterface */
    private $solicitudDetailRepository;

    public function __construct(
        PresupuestoRepositoryInterface $budgets,
        PresupuestoDocumentRepositoryInterface $documents,
        PresupuestoEnvioRepositoryInterface $sends,
        SelectablePresupuestoTasaRepositoryInterface $tasas,
        SolicitudDetailRepositoryInterface $solicitudDetailRepository
    )
    {
        $this->budgets = $budgets;
        $this->documents = $documents;
        $this->sends = $sends;
        $this->tasas = $tasas;
        $this->solicitudDetailRepository = $solicitudDetailRepository;
    }

    public function execute(string $id): Result
    {
    
        if (!$budget = $this->budgets->findById($id)) 
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }

        $tasas     = $this->tasas->findByAcademicYear($budget->getAnyoAcademico());
        $documents = $this->documents->findByPresupuestoId($id);
        $sends     = $this->sends->findByPresupuestoId($id); 
        $solicitud = $this->solicitudDetailRepository->findByCodnum($budget->getSolicitudId());    
        
        $rateById = [];
        foreach ($tasas as $rate) {
            $rateById[(string) $rate->getId()] = $rate;
        }
        
        return Result::ok(
            new PresupuestoDetailReadModel(
            $budget,
            $solicitud,
            $tasas,
            $rateById,
            $documents,
            $sends
        ));
    }
}
