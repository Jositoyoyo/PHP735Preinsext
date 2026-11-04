<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\Get\GetPresupuestoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoDetailController extends BaseController
{
    
    /** @var GetPresupuestoUseCase */
    private $useCase;

    public function __construct(GetPresupuestoUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(Request $request): Response
    {

        $result = $this->useCase->execute(
            trim((string) $request->attributes->get('id', ''))
        );
        
        if ($result->isFailure()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/solicitudes');
        }

        $data     = $result->getData();
        $rates    = $data->getTasas();
        $budget   = $data->getBudget();
        $solicitud= $data->getSolicitudDetail();
        $rateById = $data->getRateById();
        $idemKey  = bin2hex(random_bytes(24));

        return $this->render('@backoffice/pages/presupuesto/detail/index.html.twig', [
            'presupuesto'         => $budget,
            'solicitud'           => $solicitud,
            'tasasSeleccionables' => $rates,
            'tasaPorId'           => $rateById,
            'idempotencyKey'      => $idemKey,
        ]);
        
    }
}
