<?php

namespace Backoffice\Presentation\Controller\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TipoCreateFormController extends BaseController
{
    /** @var CreateTipoCursoUseCase */
    private $create;
    /** @var TipoCursoFormType */
    private $formType;
    /** @var string|null */
    private $anyoAcademico;

    public function __construct(CreateTipoCursoUseCase $create, TipoCursoFormType $formType)
    {
        $this->create = $create;
        $this->formType = $formType;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.tipos_curso.messages.forbidden');
            return $this->redirect('backoffice/tipos_curso');
        }

        $this->anyoAcademico = $this->getSessionService()->getSelectedPeriodoAnyoAcademico();
        $this->formType->createForm(['activo' => true]);
        return $request->isMethod('POST') ? $this->handleActionRequest($request) : $this->renderView();
    }

    private function handleActionRequest(Request $request): Response
    {
        $form = $this->formType->getForm();
        $form->submit($request->request->all('tipo_curso_form'));
        if (!$form->isValid()) {
            return $this->renderView();
        }

        $command = CreateTipoCursoCommand::fromArray($form->getData());
        $command->anyAnyaca = $this->anyoAcademico;
        $result = $this->create->execute($command);
        if ($result->isSuccess()) {
            $this->flashBag('success', 'backoffice.tipos_curso.messages.created');
            return $this->redirect('backoffice/tipos_curso');
        }

        $errors = $result->getMeta()['errors'] ?? [];
        if ($errors === []) {
            $form->addError(new FormError($this->translator($result->getMessage())));
        }
        return $this->renderView($errors);
    }

    private function renderView(array $errors = []): Response
    {
        $form = $this->formType->getForm();
        foreach ($errors as $field => $message) {
            if ($form->has($field)) {
                $this->formType->setErrorsList([$field => $message]);
            } else {
                $form->addError(new FormError($this->translator($message)));
            }
        }
        return $this->render('@backoffice/pages/tipo_curso/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => false,
            'tipoCurso' => null,
            'anyoAcademico' => $this->anyoAcademico,
        ]);
    }
}
