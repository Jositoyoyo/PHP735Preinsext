<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\CreateRevision\CreateRevisionPresupuestoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoCreateRevisionController extends BaseController
{

    /** @var CreateRevisionPresupuestoUseCase */
    private $createRevision;

    public function __construct(CreateRevisionPresupuestoUseCase $createRevision)
    {
        $this->createRevision = $createRevision;
    }

    public function __invoke(Request $request): Response
    {

        $solicitudId = trim((string) $request->attributes->get('id', ''));
        $idAdmin = $this->getSessionService()->getSessionData()->getAdminId();
        
        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'backoffice.presupuestos.messages.csrf_invalid');
            return $this->redirect('backoffice/presupuestos/historial', ['solicitudId' => $solicitudId]);
        }

        $result = $this->createRevision->execute($solicitudId, $idAdmin);

        if ($result->isSuccess()) 
        {
            $this->flashBag('success', $result->getMessage());
            $id = $result->getData()->getId();
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        if($result->getStatusCode() === ResultCode::BAD_REQUEST)
        {
            $this->flashBag('warning', $result->getMessage());
            return $this->redirect('backoffice/presupuestos/historial', ['solicitudId' => $solicitudId]);
        }

        $this->flashBag('danger', $result->getMessage());
        return $this->redirect('backoffice/solicitudes');

    }
  
}
