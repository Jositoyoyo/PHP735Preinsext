<?php

namespace Preinsext\Presentation\Controller\Acceso;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Presentation\Form\Acceso\AccesoFormType;
use Preinsext\Application\UseCase\Acceso\AccesoUseCase;
use Preinsext\Application\UseCase\Acceso\AccesoCommand;

class AccesoController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var AccesoUseCase */
    protected $handler;
    /** @var AccesoFormType */
    protected $formType;

    public function __construct(AccesoUseCase $handler, AccesoFormType $formType)
    {
        $this->handler  = $handler;
        $this->formType = $formType;
    }

    public function __invoke(Request $request): Response
    {

        if (!$this->getSessionService()->isAcceso()) 
        {
            return $request->isMethod('POST') 
                ? $this->handleActionRequest($request) 
                : $this->renderView();
        }

        return $this->redirect('preinsext.home');

    }

    private function handleActionRequest(Request $request): Response
    {

        $result = $this->handler->handle(
            new AccesoCommand($request->request->all('form'))
        );

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->renderView();
        }

        $persona = $result->getData('persona');
        $periodo = $result->getData('periodo');
        
        $this->getSessionService()->iniciarSesion(
            $persona, 
            $periodo !== null ? $periodo->getAnyoAcademico() : null
        );

        return !$persona->getReferencia() 
            ? $this->redirect('preinsext.home') 
            : $this->redirect('preinsext.referencia');
        
    }

    private function renderView(): Response 
    {
        $this->formType->createForm();
        return $this->render('@preinsext/pages/acceso/index.html.twig', [
            'form' => $this->formType->getForm()->createView(),
        ]);

    }
}
