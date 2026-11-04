<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\Send\SendPresupuestoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoSendController extends BaseController
{

    /** @var SendPresupuestoUseCase */
    private $useCase;

    public function __construct(SendPresupuestoUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(Request $request): Response
    {

        $id = trim((string) $request->attributes->get('id', ''));
        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'backoffice.presupuestos.messages.csrf_invalid');
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        $result = $this->useCase->execute(
            $id,
            $request->request->get('idempotencyKey', ''),
            $request->request->get('nota'),
            $this->getUserId()
        );

        $this->flashBag($result->isSuccess() ? 'success' : 'danger', $result->getMessage());

        return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
    }

    private function getUserId(): string
    {
        return trim((string) $this->getSessionService()->getSessionData()->getAdminId());
    }
    
}
