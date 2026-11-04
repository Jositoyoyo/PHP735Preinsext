<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\CreateDraft\CreateDraftPresupuestoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoCreateDraftController extends BaseController
{

    /** @var CreateDraftPresupuestoUseCase */
    private $useCase;

    public function __construct(CreateDraftPresupuestoUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(Request $request): Response
    {

        $solicitudId = $request->attributes->get('solicitudId', '');
        $adminId = $this->getSessionService()->getSessionData()->getAdminId();

        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'backoffice.presupuestos.messages.csrf_invalid');
            return $this->redirect('backoffice/solicitudes/gestionar', ['codnum' => $solicitudId]);
        }

        $result = $this->useCase->execute($solicitudId, $adminId);

        if ($result->getStatusCode() === ResultCode::INVALID) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/solicitudes/gestionar', ['codnum' => $solicitudId]);
        }

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/presupuestos/historial', ['solicitudId' => $solicitudId]);
        }

        $presupuestiId = $result->getData()->getId();
        $this->flashBag('success', $result->getMessage());
        return $this->redirect('backoffice/presupuestos/ver', ['id' => $presupuestiId]);
        
    }
}
