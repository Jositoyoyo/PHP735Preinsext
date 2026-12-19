<?php

namespace Backoffice\Presentation\Controller\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Listing\ListTipoCursosUseCase;
use Backoffice\Application\UseCase\TipoCurso\Listing\TipoCursoListCriteria;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Response;

class TipoCursoListController extends BaseController
{
    /** @var ListTipoCursosUseCase */
    private $listTiposCursoUseCase;

    public function __construct(ListTipoCursosUseCase $listTiposCursoUseCase)
    {
        $this->listTiposCursoUseCase = $listTiposCursoUseCase;
    }

    public function __invoke(): Response
    {
        $result = $this->listTiposCursoUseCase->execute(new TipoCursoListCriteria(false, (string) $this->getSessionService()->getSelectedPeriodoAnyoAcademico()));

        return $this->render('@backoffice/pages/tipo_curso/list/index.html.twig', [
            'tiposCurso' => $result->getData()->getItems(),
            'canWrite' => $this->getSessionService()->getSessionData()->isSuperUser(),
        ]);
    }
}
