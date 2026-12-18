<?php

namespace Backoffice\Presentation\Controller\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Delete\DeleteTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Delete\DeleteTipoCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TipoCursoDeleteController extends BaseController
{
    /** @var DeleteTipoCursoUseCase */
    private $deleteTipoCursoUseCase;

    public function __construct(DeleteTipoCursoUseCase $deleteTipoCursoUseCase)
    {
        $this->deleteTipoCursoUseCase = $deleteTipoCursoUseCase;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.tipos_curso.messages.forbidden');
            return $this->redirect('backoffice/tipos_curso');
        }

        $codnum = (string) $request->attributes->get('codnum', '');
        if ($codnum === '') {
            $this->flashBag('danger', 'backoffice.tipos_curso.messages.not_found');
            return $this->redirect('backoffice/tipos_curso');
        }

        $result = $this->deleteTipoCursoUseCase->execute(new DeleteTipoCursoCommand($codnum));

        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', 'backoffice.tipos_curso.messages.deleted');
        } else {
            $this->flashBag('danger', $result->getMessage());
        }

        return $this->redirect('backoffice/tipos_curso');
    }
}
