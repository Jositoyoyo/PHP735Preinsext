<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Application\UseCase\Curso\Listing\ListCursosUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CursoListController extends BaseController
{

    /** @var ListCursosUseCase */
    private $listCursosUseCase;
    /** @var UimpRepositoryInterface */
    private $uimp;

    public function __construct(ListCursosUseCase $listCursosUseCase, UimpRepositoryInterface $uimp)
    {
        $this->listCursosUseCase = $listCursosUseCase;
        $this->uimp = $uimp;
    }

    public function __invoke(Request $request): Response
    {
        $anyaca  = $this->getSessionService()->getSelectedPeriodoAnyoAcademico();
        $criteria = new CursoListCriteria((string) $anyaca, $request->query->all());
        $result = $this->listCursosUseCase->execute($criteria);
        $language = strpos($request->getLocale(), 'en') === 0 ? 'descen' : 'desces';
        $weeks = [];
        foreach ($this->uimp->findAllSemanasIncludingInactive() as $item) {
            $weeks[(string) $item->numero] = trim((string) $item->$language) ?: (string) $item->numero;
        }
        $months = [];
        foreach ($this->uimp->findAllMeses() as $item) {
            $months[(string) $item->mes] = trim((string) $item->$language) ?: (string) $item->mes;
        }
        $selectedWeek = $criteria->get('semanas');
        if ($selectedWeek !== '' && !isset($weeks[$selectedWeek]) && !isset($criteria->getErrors()['semanas'])) {
            $weeks[$selectedWeek] = $selectedWeek;
        }
        $selectedMonth = $criteria->get('mes');
        if ($selectedMonth !== '' && !isset($months[$selectedMonth]) && !isset($criteria->getErrors()['mes'])) {
            $months[$selectedMonth] = $selectedMonth;
        }

        return $this->render('@backoffice/pages/curso/list/index.html.twig', [
            'cursos' => $result->getData()->getItems(),
            'criteria' => $criteria,
            'weeks' => $weeks,
            'months' => $months,
        ]);

    }
}
