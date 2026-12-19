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
        $data    = $result->getData();
        $periodo = $data['periodo'];
        $year    = trim((string) $session->getSelectedPeriodoAnyoAcademico());

        if ($periodo === null || $year === '' || $year !== trim((string) $periodo->getAnyoAcademico())) 
        {
            $session->setSelectedPeriodoCodnum(null);
            $session->setSelectedPeriodoAnyoAcademico(null);
            $periodo = null;
        }

        $this->panelFormType->createForm([
            'seleccionado' => $periodo ? $periodo->getCodnum() : null, 
            'periodos' => $data['periodos']]);
        
        return $this->render('@backoffice/pages/panel/index.html.twig', [
            'periodo'     => $periodo,
            'hasPeriodos' => count($data['periodos']) > 0,
            'periodForm'  => $this->panelFormType->getForm()->createView(),
        ]);
        
    }
}
