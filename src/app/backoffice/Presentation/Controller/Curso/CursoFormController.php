<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\Create\CreateCursoCommand;
use Backoffice\Application\UseCase\Curso\Create\CreateCursoUseCase;
use Backoffice\Application\UseCase\Curso\Get\GetCursoUseCase;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoCommand;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Curso\CursoFormType;
use Backoffice\Application\Service\Plan\PlanPeriodoFormatter;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormError;

class CursoFormController extends BaseController
{
    /** @var CreateCursoUseCase */
    private $createCursoUseCase;

    /** @var GetCursoUseCase */
    private $getCursoUseCase;

    /** @var UpdateCursoUseCase */
    private $updateCursoUseCase;

    /** @var CursoFormType */
    private $cursoFormType;
    /** @var PlanPeriodoFormatter */
    private $formatter;
    /** @var UimpRepositoryInterface */
    private $uimp;

    public function __construct(
        CreateCursoUseCase $createCursoUseCase,
        GetCursoUseCase $getCursoUseCase,
        UpdateCursoUseCase $updateCursoUseCase,
        CursoFormType $cursoFormType,
        PlanPeriodoFormatter $formatter,
        UimpRepositoryInterface $uimp
    ) {
        $this->createCursoUseCase = $createCursoUseCase;
        $this->getCursoUseCase = $getCursoUseCase;
        $this->updateCursoUseCase = $updateCursoUseCase;
        $this->cursoFormType = $cursoFormType;
        $this->formatter = $formatter;
        $this->uimp = $uimp;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.cursos.messages.forbidden');
            return $this->redirect('backoffice/cursos');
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

        $this->cursoFormType->createForm($context['initialData']);
        $form = $this->cursoFormType->getForm();

        return $this->render('@backoffice/pages/curso/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => $context['isEdit'],
            'curso' => $context['curso'],
        ]);
    }

    private function handlePostRequest(Request $request): Response
    {
        $context = $this->resolveContext($request);
        if ($context['redirect'] instanceof Response) {
            return $context['redirect'];
        }

        $this->cursoFormType->createForm($context['initialData']);
        $form = $this->cursoFormType->getForm();
        $form->submit($request->request->all('curso_form'));

        if ($form->isSubmitted() && $form->isValid()) 
        {
            $data = $form->getData();
            $result = $context['isEdit']
                ? $this->updateCursoUseCase->execute((string) $context['codnum'], UpdateCursoCommand::fromArray($data))
                : $this->createCursoUseCase->execute(CreateCursoCommand::fromArray($data));

            if ($result->isFailure()) 
            {
                $errors = $result->getMeta()['errors'] ?? [];
                if ($errors === []) {
                    $form->addError(new FormError($this->translator($result->getMessage())));
                } else {
                    $this->cursoFormType->setErrorsList($errors);
                }
            } else {
                $this->flashBag('success', $context['isEdit'] ? 'backoffice.cursos.messages.saved' : 'backoffice.cursos.messages.created');
                return $this->redirect('backoffice/cursos');
            }
            
        }

        return $this->render('@backoffice/pages/curso/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => $context['isEdit'],
            'curso' => $context['curso'],
        ]);
    }

    private function resolveContext(Request $request): array
    {
        $codnumParam = $request->attributes->get('codnum');
        $codnum = $codnumParam !== null ? (string) $codnumParam : null;
        $isEdit = $codnum !== null;
        $curso = null;
        $initialData = [
            'centro' => '2',
            'anio' => (int) date('Y'),
            'any_anyaca' => $this->getSessionService()->getSelectedPeriodoAnyoAcademico(),
        ];

        if ($isEdit) {
            $result = $this->getCursoUseCase->execute((string) $codnum);
            if ($result->getStatusCode() !== ResultCode::OK) {
                $this->flashBag('danger', $result->getMessage());
                return [
                    'redirect' => $this->redirect('backoffice/cursos'),
                    'codnum' => $codnum,
                    'isEdit' => $isEdit,
                    'curso' => null,
                    'initialData' => [],
                ];
            }

            $curso = $result->getData();
            $initialData = [
                'codalf' => $curso->getCodalf(),
                'nomes' => $curso->getNomes(),
                'nomen' => $curso->getNomen(),
                'desces' => $curso->getDesces(),
                'descen' => $curso->getDescen(),
                'centro' => $curso->getCentro(),
                'any_anyaca' => $curso->getAnyAnyaca(),
                'tipo_codalf' => $curso->getTipoCodalf(),
                'fecha_inicio' => $curso->getFechaInicio(),
                'fecha_fin' => $curso->getFechaFin(),
                'numhor' => $curso->getNumhor(),
                'num_semanas' => $curso->getNumSemanas() !== null ? (string) $curso->getNumSemanas() : null,
                'mes' => $curso->getMes() !== null ? (string) $curso->getMes() : null,
                'anio' => $curso->getAnio(),
            ];
            if ($curso->getTipoCodalf() !== '51') {
                $descripciones = $this->formatter->descripcionesCurso($curso->getFechaInicio(), $curso->getFechaFin(), $this->uimp->findAllMeses());
                if ($descripciones !== null) {
                    $initialData['desces'] = $descripciones['desces'];
                    $initialData['descen'] = $descripciones['descen'];
                }
            }
        }

        return [
            'redirect' => null,
            'codnum' => $codnum,
            'isEdit' => $isEdit,
            'curso' => $curso,
            'initialData' => $initialData,
        ];
    }
}
