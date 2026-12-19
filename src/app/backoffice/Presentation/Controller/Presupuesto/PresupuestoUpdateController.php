<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\UpdateDraft\UpdateDraftCommand;
use Backoffice\Application\UseCase\Presupuesto\UpdateDraft\UpdateDraftPresupuestoUseCase;
use Backoffice\Domain\Exception\InvalidPresupuestoException;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoUpdateController extends BaseController
{

    /** @var UpdateDraftPresupuestoUseCase */
    private $update;

    public function __construct(UpdateDraftPresupuestoUseCase $update)
    {
        $this->update = $update;
    }

    public function __invoke(Request $request): Response
    {
        
        $id = trim((string) $request->attributes->get('id', ''));
        $idAdmin = $this->getSessionService()->getSessionData()->getAdminId();

        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'backoffice.presupuestos.messages.csrf_invalid');
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        try {
            $result = $this->update->execute(
                new UpdateDraftCommand(
                    $id,
                    $request->request->get('rowVersion', ''),
                    $request->request->all('lineas'),
                    $idAdmin
                )
            );
        } catch (InvalidPresupuestoException $exception) {
            $this->flashBag('danger', $exception->getMessage());
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        if(!$result->isSuccess()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }
        
        $this->flashBag('success', $result->getMessage());
        return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);

    }
}
