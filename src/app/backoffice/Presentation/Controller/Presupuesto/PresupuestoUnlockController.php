<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\Unlock\UnlockPresupuestoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoUnlockController extends BaseController
{
    /** @var UnlockPresupuestoUseCase */
    private $unlock;

    public function __construct(UnlockPresupuestoUseCase $unlock)
    {
        $this->unlock = $unlock;
    }

    public function __invoke(Request $request): Response
    {

        $idDraft    = trim((string) $request->attributes->get('id', ''));
        $rowVersion = trim((string) $request->request->get('rowVersion', ''));
        $userId     = trim((string) $this->getSessionService()->getSessionData()->getAdminId());

        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'backoffice.presupuestos.messages.csrf_invalid');
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $idDraft]);
        }

        $result = $this->unlock->execute(
            $idDraft,
            $rowVersion,
            $userId
        );

        if($result->isSuccess())
        {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $idDraft]);
        }

        $this->flashBag('danger', $result->getMessage());
        return $this->redirect('backoffice/presupuestos/ver', ['id' => $idDraft]);

    }

}
