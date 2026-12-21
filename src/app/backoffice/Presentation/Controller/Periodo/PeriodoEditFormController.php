<?php

namespace Backoffice\Presentation\Controller\Periodo;

use Backoffice\Application\UseCase\Periodo\Get\GetPeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Periodo\PeriodoFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormError;

class PeriodoEditFormController extends BaseController
{
    /** @var GetPeriodoUseCase */
    private $getPeriodoUseCase;

    /** @var UpdatePeriodoUseCase */
    private $updatePeriodoUseCase;

    /** @var PeriodoFormType */
    private $periodoFormType;

    public function __construct(
        GetPeriodoUseCase $getPeriodoUseCase,
        UpdatePeriodoUseCase $updatePeriodoUseCase,
        PeriodoFormType $periodoFormType
    ) {
        $this->getPeriodoUseCase = $getPeriodoUseCase;
        $this->updatePeriodoUseCase = $updatePeriodoUseCase;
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

        $result = $this->updatePeriodoUseCase->execute((string) $context['codnum'], UpdatePeriodoCommand::fromArray($data));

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
            $this->flashBag('success', 'backoffice.periodos.messages.saved');
            $session = $this->getSessionService();
            if ((string) $session->getSelectedPeriodoCodnum() === (string) $context['codnum'] && $result->getData() !== null) {
                $session->setSelectedPeriodoAnyoAcademico($result->getData()->getAnyoAcademico());
            }
            return $this->redirect('backoffice/periodos');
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
        $codnum = trim((string) $request->attributes->get('codnum'));
        $result = $this->getPeriodoUseCase->execute($codnum);
        if ($result->getStatusCode() !== ResultCode::OK) {
            $this->flashBag('danger', $result->getMessage());
            return [
                'redirect' => $this->redirect('backoffice/periodos'),
                'codnum' => $codnum,
                'isEdit' => true,
                'periodo' => null,
                'initialData' => [],
            ];
        }

        $periodo = $result->getData();
        $initialData = [
            'descripcion' => $periodo->getDescripcion(),
            'anyo_academico' => $periodo->getAnyoAcademico(),
            'fecha_desde' => $periodo->getFechaDesde(),
            'fecha_hasta' => $periodo->getFechaHasta(),
        ];
        return [
            'redirect' => null,
            'codnum' => $codnum,
            'isEdit' => true,
            'periodo' => $periodo,
            'initialData' => $initialData,
            'canChangeYear' => $this->updatePeriodoUseCase->canChangeYear($periodo->getAnyoAcademico()),
        ];
    }
}
