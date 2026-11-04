<?php

namespace Preinsext\Presentation\Controller\Referencia;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Preinsext\Presentation\Controller\BaseController;
use Preinsext\Presentation\Form\Referencia\ReferenciaFormType;

class ReferenciaController extends BaseController
{

    /** @var ReferenciaFormType */
    private $formType;

    public function __construct(ReferenciaFormType $formType)
    {
        $this->formType = $formType;
    }

    public function __invoke(Request $request): Response
    {
        return $request->isMethod('POST') 
            ? $this->handleActionRequest($request) 
            : $this->handleViewRequest();
    }

    private function handleViewRequest(): Response
    {
        $this->formType->createForm();
        return $this->render('@preinsext/pages/referencia/index.html.twig', [
            'form' => $this->formType->getForm()->createView(),
        ]);
    }

    private function handleActionRequest(Request $request): Response
    {
        $session    =  $this->getSessionService();
        $dataForm   = $request->request->all('form');
        $referencia = $dataForm['referencia'] ?? '';

        if($referencia !== $session->getReferencia())       
        {
            $this->flashBag('danger', 'referencia_no_coincide');
            return $this->redirect('preinsext.referencia');
        }

        $session->setIndentificacion(true);
        return $this->redirect('preinsext.home');

    }
}
