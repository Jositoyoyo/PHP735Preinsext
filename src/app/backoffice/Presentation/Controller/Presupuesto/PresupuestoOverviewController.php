<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\History\PresupuestoHistoryUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoOverviewController extends BaseController
{

    /** @var PresupuestoHistoryUseCase */
    private $useCase;

    public function __construct(PresupuestoHistoryUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(Request $request): Response
    {
        
        $solicitudId = $request->attributes->get('solicitudId', '');
        if ($this->useCase->execute($solicitudId)->getData()) 
        {
            return $this->redirect('backoffice/presupuestos/historial', ['solicitudId' => $solicitudId]);
        }

        return $this->render('@backoffice/pages/presupuesto/overview/index.html.twig', [
            'solicitudId' => $solicitudId,
        ]);

    }
}
