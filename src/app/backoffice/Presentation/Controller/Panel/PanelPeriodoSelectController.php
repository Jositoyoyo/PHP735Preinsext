<?php

namespace Backoffice\Presentation\Controller\Panel;

use Backoffice\Application\UseCase\Periodo\Select\PeriodoSelectUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PanelPeriodoSelectController extends BaseController
{

    /** @var PeriodoSelectUseCase */
    private $PeriodoSelectUseCase;

    public function __construct(PeriodoSelectUseCase $PeriodoSelectUseCase) 
    {
        $this->PeriodoSelectUseCase = $PeriodoSelectUseCase;
    }

    public function __invoke(Request $request): Response
    {

        $session = $this->getSessionService();
        $data   = $request->request->all('panel_form');
        $codnum = $data['periodo_codnum'] ?? null;
        if (!is_string($codnum) || trim($codnum) === '') {
            $this->flashBag('danger', 'app.panel.period_selector.required');
            return $this->redirect('backoffice/panel');
        }
        $result = $this->PeriodoSelectUseCase->execute($codnum);

        if ($result->isFailure()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/panel');
        }

        $periodo = $result->getData();
        $codnum  = $periodo->getCodnum();
        $anyaca  = $periodo->getAnyoAcademico();

        if (trim((string) $anyaca) === '') {
            $this->flashBag('danger', 'app.panel.period_not_found');
            return $this->redirect('backoffice/panel');
        }

        $session->setSelectedPeriodoCodnum($codnum);
        $session->setSelectedPeriodoAnyoAcademico($anyaca);

        return $this->redirect('backoffice/solicitudes');

    }

}
