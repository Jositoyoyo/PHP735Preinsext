<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\Get\GetTasaUseCase;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Tasa\TasaFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TasaEditFormController extends BaseController
{

    /** @var UpdateTasaUseCase */ 
    private $update;
    /** @var GetTasaUseCase */ 
    private $get;
    /** @var TasaFormType */ 
    private $formType;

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
        
        return $request->isMethod('POST')
            ? $this->handleActionRequest($request)
            : $this->handleViewRequest($request);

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
        $command = new UpdateTasaCommand(
            $tasa->getCursoCodigo(),
            $tasa->getAnyoAcademico(),
            $tasa->getDescripcion(),
            $tasa->getImporte(),
            $tasa->getDescripcionIngles(),
            $tasa->getConceptoPresupuesto(),
            $tasa->getAmbitoPresupuesto()
        );
        return $this->renderView($command);
    }

    private function handleActionRequest(Request $request): Response
    {

        $id      = trim((string) $request->attributes->get('id', ''));
        $command = UpdateTasaCommand::fromArray($request->request->all('form'));
        $result  = $this->update->execute($id, $command);

        if ($result->isSuccess()) 
        {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/tasas');
        }

        return $this->renderView($command, $result->getData());

    }

    private function renderView(?UpdateTasaCommand $command = null, array $errors = []): Response
    {
        $this->formType->createForm($command, ['data_class' => UpdateTasaCommand::class]);
        $this->formType->setErrorsList($errors);

        return $this->render('@backoffice/pages/tasa/form/index.html.twig', [
            'form'   => $this->formType->getForm()->createView(), 
            'isEdit' => true, 
            'errors' => $errors
        ]);
    }
}
