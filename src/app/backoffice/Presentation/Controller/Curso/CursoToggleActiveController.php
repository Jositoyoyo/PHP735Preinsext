<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\ToggleActive\ToggleActiveCursoCommand;
use Backoffice\Application\UseCase\Curso\ToggleActive\ToggleActiveCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CursoToggleActiveController extends BaseController
{
    
    /** @var ToggleActiveCursoUseCase */
    private $cursoToggleActiveUseCase;

    public function __construct(ToggleActiveCursoUseCase $cursoToggleActiveUseCase)
    {
        $this->cursoToggleActiveUseCase = $cursoToggleActiveUseCase;
    }

    public function __invoke(Request $request): Response
    {

        $result = $this->cursoToggleActiveUseCase->execute(new ToggleActiveCursoCommand(
            (string) $request->attributes->get('codnum', ''), 
            (string) $request->attributes->get('action', '')
        ));

        if ($result->getStatusCode() === ResultCode::OK) 
        {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/cursos');
        }

        $this->flashBag('danger', $result->getMessage());
        return $this->redirect('backoffice/cursos');

    }
}
