<?php

namespace Backoffice\Presentation\Controller\Periodo;

use Backoffice\Application\UseCase\Periodo\Listing\ListPeriodosUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Response;

class PeriodoListController extends BaseController
{
    /** @var ListPeriodosUseCase */
    private $listPeriodosUseCase;

    public function __construct(ListPeriodosUseCase $listPeriodosUseCase)
    {
        $this->listPeriodosUseCase = $listPeriodosUseCase;
    }

    public function __invoke(): Response
    {
        $result = $this->listPeriodosUseCase->execute();
        return $this->render('@backoffice/pages/periodo/list/index.html.twig', [
            'periodos' => $result->getData()->getItems(),
        ]);
    }
}
