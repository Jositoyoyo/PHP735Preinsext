<?php

namespace Backoffice\Presentation\Controller\Periodo;

use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Periodo\PeriodoFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormError;

class PeriodoCreateFormController extends BaseController
{
    /** @var CreatePeriodoUseCase */
    private $createPeriodoUseCase;

    /** @var PeriodoFormType */
    private $periodoFormType;

    public function __construct(
        CreatePeriodoUseCase $createPeriodoUseCase,
        PeriodoFormType $periodoFormType
    ) {
        $this->createPeriodoUseCase = $createPeriodoUseCase;
        $this->periodoFormType = $periodoFormType;
    }

    public function __invoke(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            return $this->handlePostRequest($request);
        }

        return $this->handleGetRequest($request);
    }

    private function handleGetRequest(Request $request): Response
    {
        $context = $this->resolveContext($request);
        if ($context['redirect'] instanceof Response) {
            return $context['redirect'];
        }

        $this->periodoFormType->createForm($context['initialData']);
        $form = $this->periodoFormType->getForm();

        return $this->render('@backoffice/pages/periodo/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => $context['isEdit'],
            'periodo' => $context['periodo'],
            'canChangeYear' => $context['canChangeYear'],
        ]);
    }

    private function handlePostRequest(Request $request): Response
    {
        $context = $this->resolveContext($request);
        if ($context['redirect'] instanceof Response) {
            return $context['redirect'];
        }

        $this->periodoFormType->createForm($context['initialData']);
        $form = $this->periodoFormType->getForm();

        $data = $request->request->all('periodo_form');
        $form->submit($data);

        $result = $this->createPeriodoUseCase->execute(CreatePeriodoCommand::fromArray($data));

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST) 
        {
            
            $errors = $result->getMeta()['errors'] ?? ($result->getMessage() === 'backoffice.periodos.messages.anyo_exists'
                ? ['anyo_academico' => $result->getMessage()]
                : []);
            if ($errors === []) {
                $form->addError(new FormError($this->translator($result->getMessage())));
            } else {
                $this->periodoFormType->setErrorsList($errors);
            }
        } else {
            $this->flashBag('success', 'backoffice.periodos.messages.created');
            $session = $this->getSessionService();
            $noSelection = trim((string) $session->getSelectedPeriodoCodnum()) === ''
                || trim((string) $session->getSelectedPeriodoAnyoAcademico()) === '';
            return $this->redirect($noSelection ? 'backoffice/panel' : 'backoffice/periodos');
        }

        return $this->render('@backoffice/pages/periodo/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => $context['isEdit'],
            'periodo' => $context['periodo'],
            'canChangeYear' => $context['canChangeYear'],
        ]);
    }

    private function resolveContext(Request $request): array
    {
        return [
            'redirect' => null,
            'isEdit' => false,
            'periodo' => null,
            'initialData' => [],
            'canChangeYear' => true,
        ];
    }
}
