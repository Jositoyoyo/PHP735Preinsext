<?php

namespace Backoffice\Presentation\Controller\Panel;

use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\UseCase\Panel\PanelViewUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Panel\PanelFormType;

class PanelViewController extends BaseController
{

    /** @var PanelViewUseCase */
    private $panelViewUseCase;

    /** @var PanelFormType */
    private $panelFormType;

    public function __construct(PanelViewUseCase $panelViewUseCase, PanelFormType $panelFormType) 
    {
        $this->panelViewUseCase = $panelViewUseCase;
        $this->panelFormType = $panelFormType;
    }

    public function __invoke(): Response
    {
        
        $session = $this->getSessionService();
        $codnum  = $session->getSelectedPeriodoCodnum();
        $result  = $this->panelViewUseCase->execute($codnum);
        $periodo = $result->getData();

        if(!$periodo) 
        {
            $this->flashBag('danger', 'app.panel.period_not_found');
            return $this->redirect('backoffice/periodos');
        }

        $codnum = $periodo->getCodnum();
        $anyaca = $periodo->getAnyoAcademico();

        $session->setSelectedPeriodoCodnum($codnum);
        $session->setSelectedPeriodoAnyoAcademico($anyaca);

        $this->panelFormType->createForm($codnum);
        
        return $this->render('@backoffice/pages/panel/index.html.twig', [
            'periodo'    => $periodo,
            'periodForm' => $this->panelFormType->getForm()->createView(),
        ]);
        
    }
}
