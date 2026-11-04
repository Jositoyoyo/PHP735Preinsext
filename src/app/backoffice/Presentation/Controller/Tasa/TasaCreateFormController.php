<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Tasa\TasaFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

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
        
        return $request->isMethod('POST')
            ? $this->handleActionRequest($request)
            : $this->renderView();

    }

    private function handleActionRequest(Request $request): Response
    {
        $command = CreateTasaCommand::fromArray($request->request->all('form'));
        $result  = $this->create->execute($command);
        
        if ($result->isSuccess()) 
        {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/tasas');
        }

        return $this->renderView(
            $command,
            $result->getData()
        );

    }

    private function renderView(?CreateTasaCommand $command = null, array $errors = []): Response
    {
        $this->formType->createForm($command, ['data_class' => CreateTasaCommand::class]);
        $this->formType->setErrorsList($errors);

        return $this->render('@backoffice/pages/tasa/form/index.html.twig', [
            'form'   => $this->formType->getForm()->createView(), 
            'isEdit' => false, 
            'errors' => $errors
        ]);
    }
}
