<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\Get\GetCursoUseCase;
use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoCommand;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Curso\CursoFormData;
use Backoffice\Presentation\Form\Curso\CursoFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CursoEditFormController extends BaseController
{
    /** @var GetCursoUseCase */
    private $getCursoUseCase;
    /** @var UpdateCursoUseCase */
    private $updateCursoUseCase;
    /** @var CursoFormType */
    private $cursoFormType;

    public function __construct(GetCursoUseCase $getCursoUseCase, UpdateCursoUseCase $updateCursoUseCase, CursoFormType $cursoFormType)
    {
        $this->getCursoUseCase = $getCursoUseCase;
        $this->updateCursoUseCase = $updateCursoUseCase;
        $this->cursoFormType = $cursoFormType;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.cursos.messages.forbidden');
            return $this->redirect('backoffice/cursos');
        }

        $codnum = (string) $request->attributes->get('codnum', '');
        $result = $this->getCursoUseCase->execute($codnum);
        if ($result->getStatusCode() !== ResultCode::OK) {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/cursos');
        }

        $curso = $result->getData();
        $this->cursoFormType->createForm(CursoFormData::fromCurso($curso));
        if ($request->isMethod('POST')) {
            return $this->handlePostRequest($request, $codnum, $curso);
        }

        return $this->handleGetRequest($curso);
    }

    private function handlePostRequest(Request $request, string $codnum, CursoDetailReadModel $curso): Response
    {
        $form = $this->cursoFormType->getForm();
        $form->submit($request->request->all('curso_form'));

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->updateCursoUseCase->execute($codnum, UpdateCursoCommand::fromArray($form->getData()));
            if ($result->isSuccess()) {
                $this->flashBag('success', 'backoffice.cursos.messages.saved');
                return $this->redirect('backoffice/cursos');
            }
            $errors = $result->getMeta()['errors'] ?? [];
            if ($errors === []) {
                $form->addError(new FormError($this->translator($result->getMessage())));
            } else {
                $this->cursoFormType->setErrorsList($errors);
            }
        }

        return $this->handleGetRequest($curso);
    }

    private function handleGetRequest(CursoDetailReadModel $curso): Response
    {
        return $this->render('@backoffice/pages/curso/form/index.html.twig', [
            'form' => $this->cursoFormType->getForm()->createView(),
            'isEdit' => true,
            'curso' => $curso,
        ]);
    }
}
