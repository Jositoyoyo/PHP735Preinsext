<?php

namespace Backoffice\Presentation\Controller\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Get\GetTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormError;

class TipoCursoFormController extends BaseController
{
    /** @var CreateTipoCursoUseCase */
    private $createTipoCursoUseCase;

    /** @var GetTipoCursoUseCase */
    private $getTipoCursoUseCase;

    /** @var UpdateTipoCursoUseCase */
    private $updateTipoCursoUseCase;

    /** @var TipoCursoFormType */
    private $tipoCursoFormType;

    public function __construct(
        CreateTipoCursoUseCase $createTipoCursoUseCase,
        GetTipoCursoUseCase $getTipoCursoUseCase,
        UpdateTipoCursoUseCase $updateTipoCursoUseCase,
        TipoCursoFormType $tipoCursoFormType
    ) {
        $this->createTipoCursoUseCase = $createTipoCursoUseCase;
        $this->getTipoCursoUseCase = $getTipoCursoUseCase;
        $this->updateTipoCursoUseCase = $updateTipoCursoUseCase;
        $this->tipoCursoFormType = $tipoCursoFormType;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.tipos_curso.messages.forbidden');
            return $this->redirect('backoffice/tipos_curso');
        }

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

        $this->tipoCursoFormType->createForm($context['initialData']);
        $form = $this->tipoCursoFormType->getForm();

        return $this->render('@backoffice/pages/tipo_curso/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => $context['isEdit'],
            'tipoCurso' => $context['tipoCurso'],
            'anyoAcademico' => $context['anyoAcademico'],
        ]);
    }

    private function handlePostRequest(Request $request): Response
    {
        $context = $this->resolveContext($request);
        if ($context['redirect'] instanceof Response) {
            return $context['redirect'];
        }

        $this->tipoCursoFormType->createForm($context['initialData']);
        $form = $this->tipoCursoFormType->getForm();
        $form->submit($request->request->all('tipo_curso_form'));

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $command = $context['isEdit'] ? UpdateTipoCursoCommand::fromArray($data) : CreateTipoCursoCommand::fromArray($data);
            $command->anyAnyaca = $context['anyoAcademico'];
            $result = $context['isEdit']
                ? $this->updateTipoCursoUseCase->execute((string) $context['codnum'], $command)
                : $this->createTipoCursoUseCase->execute($command);

            if ($result->getStatusCode() === ResultCode::BAD_REQUEST) {
                $errors = $result->getMeta()['errors'] ?? [];
                foreach ($errors as $field => $message) {
                    if ($form->has($field)) {
                        $this->tipoCursoFormType->setErrorsList([$field => $message]);
                    } else {
                        $form->addError(new FormError($this->translator($message)));
                    }
                }
                if ($errors === []) {
                    $form->addError(new FormError($this->translator($result->getMessage())));
                }
            } else {
                $this->flashBag('success', $context['isEdit'] ? 'backoffice.tipos_curso.messages.saved' : 'backoffice.tipos_curso.messages.created');
                return $this->redirect('backoffice/tipos_curso');
            }
        }

        return $this->render('@backoffice/pages/tipo_curso/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => $context['isEdit'],
            'tipoCurso' => $context['tipoCurso'],
            'anyoAcademico' => $context['anyoAcademico'],
        ]);
    }

    private function resolveContext(Request $request): array
    {
        $codnumParam = $request->attributes->get('codnum');
        $codnum = $codnumParam !== null ? (string) $codnumParam : null;
        $isEdit = $codnum !== null;
        $tipoCurso = null;
        $initialData = [
            'activo' => true,
        ];

        if ($isEdit) {
            $result = $this->getTipoCursoUseCase->execute((string) $codnum);
            if ($result->getStatusCode() !== ResultCode::OK) {
                $this->flashBag('danger', $result->getMessage());
                return [
                    'redirect' => $this->redirect('backoffice/tipos_curso'),
                    'codnum' => $codnum,
                    'isEdit' => $isEdit,
                    'tipoCurso' => null,
                    'initialData' => [],
                ];
            }

            $tipoCurso = $result->getData();
            $initialData = [
                'nomes' => $tipoCurso->getNomes(),
                'nomen' => $tipoCurso->getNomen(),
                'desces' => $tipoCurso->getDesces(),
                'descen' => $tipoCurso->getDescen(),
                'activo' => $tipoCurso->isActivo(),
                'tipo_codalf' => $tipoCurso->getTipoCodalf(),
            ];
        }

        return [
            'redirect' => null,
            'codnum' => $codnum,
            'isEdit' => $isEdit,
            'tipoCurso' => $tipoCurso,
            'initialData' => $initialData,
            'anyoAcademico' => $isEdit ? $tipoCurso->getAnyAnyaca() : $this->getSessionService()->getSelectedPeriodoAnyoAcademico(),
        ];
    }
}
