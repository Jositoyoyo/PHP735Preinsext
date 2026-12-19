<?php

namespace Backoffice\Presentation\Controller\Periodo;

use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Get\GetPeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Periodo\PeriodoFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormError;

class PeriodoFormController extends BaseController
{
    /** @var CreatePeriodoUseCase */
    private $createPeriodoUseCase;

    /** @var GetPeriodoUseCase */
    private $getPeriodoUseCase;

    /** @var UpdatePeriodoUseCase */
    private $updatePeriodoUseCase;

    /** @var PeriodoFormType */
    private $periodoFormType;

    public function __construct(
        CreatePeriodoUseCase $createPeriodoUseCase,
        GetPeriodoUseCase $getPeriodoUseCase,
        UpdatePeriodoUseCase $updatePeriodoUseCase,
        PeriodoFormType $periodoFormType
    ) {
        $this->createPeriodoUseCase = $createPeriodoUseCase;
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

        $result = $context['isEdit']
            ? $this->updatePeriodoUseCase->execute((string) $context['codnum'], UpdatePeriodoCommand::fromArray($data))
            : $this->createPeriodoUseCase->execute(CreatePeriodoCommand::fromArray($data));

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
            $this->flashBag('success', $context['isEdit'] ? 'backoffice.periodos.messages.saved' : 'backoffice.periodos.messages.created');
            $session = $this->getSessionService();
            if ($context['isEdit'] && (string) $session->getSelectedPeriodoCodnum() === (string) $context['codnum'] && $result->getData() !== null) {
                $session->setSelectedPeriodoAnyoAcademico($result->getData()->getAnyoAcademico());
            }
            $noSelection = trim((string) $session->getSelectedPeriodoCodnum()) === ''
                || trim((string) $session->getSelectedPeriodoAnyoAcademico()) === '';
            return $this->redirect(!$context['isEdit'] && $noSelection ? 'backoffice/panel' : 'backoffice/periodos');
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
        $codnumParam = $request->attributes->get('codnum');
        $codnum = $codnumParam !== null ? trim((string) $codnumParam) : null;
        $isEdit = $codnum !== null;
        $periodo = null;
        $initialData = [];

        if ($isEdit) {
            $result = $this->getPeriodoUseCase->execute($codnum);
            if ($result->getStatusCode() !== ResultCode::OK) {
                $this->flashBag('danger', $result->getMessage());
                return [
                    'redirect' => $this->redirect('backoffice/periodos'),
                    'codnum' => $codnum,
                    'isEdit' => $isEdit,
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
        }

        return [
            'redirect' => null,
            'codnum' => $codnum,
            'isEdit' => $isEdit,
            'periodo' => $periodo,
            'initialData' => $initialData,
            'canChangeYear' => !$isEdit || $this->updatePeriodoUseCase->canChangeYear($periodo->getAnyoAcademico()),
        ];
    }
}
