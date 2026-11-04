<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\Issue\IssuePresupuestoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoIssueController extends BaseController
{

    /** @var IssuePresupuestoUseCase */
    private $issue;

    public function __construct(IssuePresupuestoUseCase $issue)
    {
        $this->issue = $issue;
    }

    public function __invoke(Request $request): Response
    {

        $id         = $request->attributes->get('id', '');
        $rowVersion = $request->request->get('rowVersion', '');
        $userId     = $this->getSessionService()->getSessionData()->getAdminId();

        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'backoffice.presupuestos.messages.csrf_invalid');
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        $result = $this->issue->execute(
            $id,
            $rowVersion,
            $userId
        );

        if($result->isSuccess())
        {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);
        }

        $this->flashBag('danger', $result->getMessage());
        return $this->redirect('backoffice/presupuestos/ver', ['id' => $id]);

    }

}
