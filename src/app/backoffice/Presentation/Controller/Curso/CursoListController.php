<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Application\UseCase\Curso\Listing\ListCursosUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Curso\CursoListFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CursoListController extends BaseController
{
    
    /** @var ListCursosUseCase */
    private $listCursosUseCase;
    /** @var CursoListFormType */
    private $filterFormType;

    public function __construct(ListCursosUseCase $listCursosUseCase, CursoListFormType $filterFormType)
    {
        $this->listCursosUseCase = $listCursosUseCase;
        $this->filterFormType = $filterFormType;
    }

    public function __invoke(Request $request): Response
    {
        $anyaca = $this->getSessionService()->getSelectedPeriodoAnyoAcademico();
        $filter = CursoListCriteria::fromArray($request->query->all(), $anyaca);
        $result = $this->listCursosUseCase->execute($filter);

        $viewData = $result->getData();
        $this->filterFormType->createForm($filter);

        return $this->render('@backoffice/pages/curso/list/index.html.twig', [
            'viewData'   => $viewData,
            'filter'     => $filter,
            'filterForm' => $this->filterFormType->getForm()->createView(),
        ]);
    }
}
