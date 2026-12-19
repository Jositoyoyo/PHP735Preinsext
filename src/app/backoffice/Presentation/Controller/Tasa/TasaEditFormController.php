<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\Get\GetTasaUseCase;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Tasa\TasaFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormError;
use Backoffice\Domain\Entity\Tasa\TasaOrigin;

class TasaEditFormController extends BaseController
{

    /** @var UpdateTasaUseCase */ 
    private $update;
    /** @var GetTasaUseCase */ 
    private $get;
    /** @var TasaFormType */ 
    private $formType;
    /** @var bool */
    private $isImported = false;

    public function __construct(UpdateTasaUseCase $update, GetTasaUseCase $get, TasaFormType $formType)
    {
        $this->update = $update;
        $this->get = $get;
        $this->formType = $formType;
    }

    public function __invoke(Request $request): Response
    {

        if (!$this->isSuperUser()) 
        {
            $this->flashBag('danger', 'backoffice.forbidden');
            return $this->redirect('backoffice/panel');
        }
        
        return $this->handleViewRequest($request);

    }

    private function handleViewRequest(Request $request): Response
    {
        $result = $this->get->execute(
            $request->attributes->get('id', 0)
        );

        if ($result->isFailure()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/tasas');
        }

        $tasa = $result->getData();
        $this->isImported = $tasa->getOrigen() === TasaOrigin::UXXI;
        $command = new UpdateTasaCommand(
            $tasa->getCursoCodigo(),
            $tasa->getAnyoAcademico(),
            $tasa->getDescripcion(),
            $tasa->getImporte(),
            $tasa->getDescripcionIngles(),
            $tasa->getConceptoPresupuesto(),
            'GENERAL'
        );
        $this->formType->createForm($command, [
            'data_class' => UpdateTasaCommand::class,
            'preserve_existing' => true,
            'identity_locked' => true,
        ]);
        return $request->isMethod('POST') ? $this->handleActionRequest($request, $command) : $this->renderView();
    }

    private function handleActionRequest(Request $request, UpdateTasaCommand $command): Response
    {

        $id      = trim((string) $request->attributes->get('id', ''));
        $form = $this->formType->getForm();
        $form->submit($request->request->all('form'));
        if (!$form->isValid()) {
            return $this->renderView();
        }
        $result  = $this->update->execute($id, $command);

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
            'isEdit' => true, 
            'isImported' => $this->isImported,
            'errors' => $errors
        ]);
    }
}
