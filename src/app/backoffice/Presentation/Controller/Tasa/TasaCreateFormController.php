<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Tasa\TasaFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormError;

class TasaCreateFormController extends BaseController
{

    /** @var CreateTasaUseCase */ 
    private $create;
    /** @var TasaFormType */ 
    private $formType;

    public function __construct(CreateTasaUseCase $create, TasaFormType $formType)
    {
        $this->create = $create;
        $this->formType = $formType;
    }
    
    public function __invoke(Request $request): Response
    {

        if (!$this->isSuperUser()) 
        {
            $this->flashBag('danger', 'backoffice.forbidden');
            return $this->redirect('backoffice/panel');
        }
        
        $command = new CreateTasaCommand();
        $command->cursoCodigo = 'MNA';
        $command->anyoAcademico = $this->getSessionService()->getSelectedPeriodoAnyoAcademico();
        $command->ambitoPresupuesto = 'GENERAL';
        $this->formType->createForm($command, ['data_class' => CreateTasaCommand::class]);
        return $request->isMethod('POST') ? $this->handleActionRequest($request, $command) : $this->renderView();

    }

    private function handleActionRequest(Request $request, CreateTasaCommand $command): Response
    {
        $form = $this->formType->getForm();
        $form->submit($request->request->all('form'));
        if (!$form->isValid()) {
            return $this->renderView();
        }
        $result  = $this->create->execute($command);
        
        if ($result->isSuccess()) 
        {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/tasas');
        }

        $errors = $result->getData();
        if (!is_array($errors)) {
            $form->addError(new FormError($this->translator($result->getMessage())));
            $errors = [];
        }
        return $this->renderView($errors);

    }

    private function renderView(array $errors = []): Response
    {
        $this->formType->setErrorsList($errors);

        return $this->render('@backoffice/pages/tasa/form/index.html.twig', [
            'form'   => $this->formType->getForm()->createView(), 
            'isEdit' => false, 
            'errors' => $errors
        ]);
    }
}
