<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\Listing\ListTasasUseCase;
use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TasaListController extends BaseController
{
    /** @var ListTasasUseCase */ 
    private $useCase;

    public function __construct(ListTasasUseCase $useCase)
    {
        $this->useCase=$useCase;
    }

    public function __invoke(Request $request): Response
    {
        
        $defaultYear = $this->getSessionService()->getSelectedPeriodoAnyoAcademico();

        $criteria = TasaListCriteria::fromArray(
            $request->query->all(),
            $defaultYear
        );

        $data = $this->useCase->execute($criteria)->getData();

        return $this->render('@backoffice/pages/tasa/list/index.html.twig',
        [
            'tasas'    => $data->getItems(),
            'total'    => $data->getTotal(),
            'criteria' => $criteria,
            'pages'    => (int)ceil($data->getTotal()/$criteria->getLimit())
        ]);
    }
}
