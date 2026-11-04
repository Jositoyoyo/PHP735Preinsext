<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Backoffice\Application\UseCase\Solicitud\Listing\SolicitudListUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Solicitud\SolicitudListFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudListController extends BaseController
{

    /** @var SolicitudListUseCase */
    private $listSolicitudesUseCase;

    /** @var SolicitudListFormType */
    private $filterFormType;

    public function __construct(SolicitudListUseCase $listSolicitudesUseCase, SolicitudListFormType $filterFormType)
    {
        $this->listSolicitudesUseCase = $listSolicitudesUseCase;
        $this->filterFormType = $filterFormType;
    }

    public function __invoke(Request $request): Response
    {

        $anyaca = $this->getSessionService()->getSelectedPeriodoAnyoAcademico();
        $filter = SolicitudListCriteria::fromArray($request->query->all(), $anyaca);
        $result = $this->listSolicitudesUseCase->execute($filter);

        $viewData = $result->getData();

        $this->filterFormType->createForm($filter);
        
        return $this->render('@backoffice/pages/solicitud/list/index.html.twig', [
            'viewData'   => $viewData,
            'filter'     => $filter,
            'filterForm' => $this->filterFormType->getForm()->createView(),
        ]);
        
    }

}
