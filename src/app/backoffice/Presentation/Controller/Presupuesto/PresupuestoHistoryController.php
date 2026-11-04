<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\History\PresupuestoHistoryUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoHistoryController extends BaseController
{

    /** @var PresupuestoHistoryUseCase */
    private $history;

    public function __construct(PresupuestoHistoryUseCase $history)
    {
        $this->history = $history;
    }

    public function __invoke(Request $request): Response
    {
        $solicitudId = $request->attributes->get('solicitudId', '');
        return $this->render('@backoffice/pages/presupuesto/history/index.html.twig', [
            'solicitudId'  => $solicitudId,
            'presupuestos' => $this->history->execute($solicitudId)->getData(),
        ]);
    }
}
