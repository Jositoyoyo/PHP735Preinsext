<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\CancelDraft\CancelDraftPresupuestoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoCancelDraftController extends BaseController
{

    /** @var CancelDraftPresupuestoUseCase */
    private $cancelDraft;

    public function __construct(CancelDraftPresupuestoUseCase $cancelDraft)
    {
        $this->cancelDraft = $cancelDraft;
    }

    public function __invoke(Request $request): Response
    {
        $id = trim((string) $request->attributes->get('id', ''));
        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'backoffice.presupuestos.messages.csrf_invalid');
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        $result = $this->cancelDraft->execute($id);

        if($result->isSuccess())
        {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        $this->flashBag('danger', $result->getMessage());
        return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
    }


}
