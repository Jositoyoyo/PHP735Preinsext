<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\UseCase\Solicitud\Continuar\SolicitudContinuarActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Continuar\SolicitudContinuarCommand;
use Preinsext\Presentation\Wizard\SolicitudWizardService;

class SolicitudContinuarController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudContinuarActionUseCase */
    private $handler;
    /** @var SolicitudWizardService */
    private $wizardService;

    public function __construct(SolicitudContinuarActionUseCase $handler, SolicitudWizardService $wizardService)
    {
        $this->handler = $handler;
        $this->wizardService = $wizardService;
    }

    public function __invoke(): Response
    {

        $session = $this->getSessionService();
   
        $result = $this->handler->handle(
            new SolicitudContinuarCommand(
                $session->getTipoDoc(),
                $session->getNumDoc()
            )
        );

        if($result->getStatusCode() === ResultCode::INVALID)
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('preinsext.home');
        }

        $solicitud = $result->getData();
        
        $session->setSolCodnum(
            $solicitud->getCodnum()
        );

        $wizard = $this->wizardService->resolve(
            $solicitud
        );

        return $this->redirect($wizard->getNextRoute());

    }


}
