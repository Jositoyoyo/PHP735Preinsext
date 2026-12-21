<?php

namespace Backoffice\Presentation\Controller\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Get\GetTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoDetailReadModel;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TipoEditFormController extends BaseController
{
    /** @var UpdateTipoCursoUseCase */
    private $update;
    /** @var GetTipoCursoUseCase */
    private $get;
    /** @var TipoCursoFormType */
    private $formType;
    /** @var TipoCursoDetailReadModel */
    private $tipoCurso;

    public function __construct(UpdateTipoCursoUseCase $update, GetTipoCursoUseCase $get, TipoCursoFormType $formType)
    {
        $this->update = $update;
        $this->get = $get;
        $this->formType = $formType;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.tipos_curso.messages.forbidden');
            return $this->redirect('backoffice/tipos_curso');
        }
        return $this->handleViewRequest($request);
    }

    private function handleViewRequest(Request $request): Response
    {
        $codnum = (string) $request->attributes->get('codnum', '');
        $result = $this->get->execute($codnum);
        if ($result->isFailure()) {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/tipos_curso');
        }

        $this->tipoCurso = $result->getData();
        $this->formType->createForm([
            'nomes' => $this->tipoCurso->getNomes(),
            'nomen' => $this->tipoCurso->getNomen(),
            'desces' => $this->tipoCurso->getDesces(),
            'descen' => $this->tipoCurso->getDescen(),
            'activo' => $this->tipoCurso->isActivo(),
            'tipo_codalf' => $this->tipoCurso->getTipoCodalf(),
        ]);
        return $request->isMethod('POST') ? $this->handleActionRequest($request, $codnum) : $this->renderView();
    }

    private function handleActionRequest(Request $request, string $codnum): Response
    {
        $form = $this->formType->getForm();
        $form->submit($request->request->all('tipo_curso_form'));
        if (!$form->isValid()) {
            return $this->renderView();
        }

        $command = UpdateTipoCursoCommand::fromArray($form->getData());
        $command->anyAnyaca = $this->tipoCurso->getAnyAnyaca();
        $result = $this->update->execute($codnum, $command);
        if ($result->isSuccess()) {
            $this->flashBag('success', 'backoffice.tipos_curso.messages.saved');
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
            'isEdit' => true,
            'tipoCurso' => $this->tipoCurso,
            'anyoAcademico' => $this->tipoCurso->getAnyAnyaca(),
        ]);
    }
}
