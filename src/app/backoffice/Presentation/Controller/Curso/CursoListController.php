<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Application\UseCase\Curso\Listing\ListCursosUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Response;

class CursoListController extends BaseController
{

    /** @var ListCursosUseCase */
    private $listCursosUseCase;

    public function __construct(ListCursosUseCase $listCursosUseCase)
    {
        $this->listCursosUseCase = $listCursosUseCase;
    }

    public function __invoke(): Response
    {
        $anyaca  = $this->getSessionService()->getSelectedPeriodoAnyoAcademico();
        $result  = $this->listCursosUseCase->execute(new CursoListCriteria((string) $anyaca));

        return $this->render('@backoffice/pages/curso/list/index.html.twig', [
            'cursos' => $result->getData()->getItems()
        ]);

    }
}
