<?php

namespace Backoffice\Presentation\Controller\Curso;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\UseCase\Curso\Delete\DeleteCursoCommand;
use Backoffice\Application\UseCase\Curso\Delete\DeleteCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;

class CursoDeleteController extends BaseController
{
    /** @var DeleteCursoUseCase */
    private $deleteCursoUseCase;

    public function __construct(DeleteCursoUseCase $deleteCursoUseCase)
    {
        $this->deleteCursoUseCase = $deleteCursoUseCase;
    }

    public function __invoke(Request $request): Response
    {

        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.cursos.messages.forbidden');
            return $this->redirect('backoffice/cursos');
        }

        $codnum = (string) $request->attributes->get('codnum', '');
        if ($codnum === '') {
            $this->flashBag('danger', 'backoffice.cursos.messages.not_found');
            return $this->redirect('backoffice/cursos');
        }

        $result = $this->deleteCursoUseCase->execute(new DeleteCursoCommand($codnum));

        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', 'backoffice.cursos.messages.deleted');
            return $this->redirect('backoffice/cursos');
        }
        
        $this->flashBag('danger', $result->getMessage());
        return $this->redirect('backoffice/cursos');

    }
}
