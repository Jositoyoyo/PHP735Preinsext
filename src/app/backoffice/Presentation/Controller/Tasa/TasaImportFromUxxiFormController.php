<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\SearchTasasFromUxxiCommand;
use Backoffice\Application\ReadModel\Tasa\SearchTasasFromUxxiResultReadModel;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\SearchTasasFromUxxiUseCase;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\TasaImportPage;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TasaImportFromUxxiFormController extends BaseController
{
    /** @var SearchTasasFromUxxiUseCase */
    private $search;

    public function __construct(SearchTasasFromUxxiUseCase $search) { $this->search = $search; }

    public function __invoke(Request $request): Response
    {

        if (!$this->isSuperUser()) 
        {
            $this->flashBag('danger', 'backoffice.tasas.messages.forbidden');
            return $this->redirect('backoffice/panel');
        }

        $year     = (string) $this->getSessionService()->getSelectedPeriodoAnyoAcademico();
        $course   = (string) $request->query->get('curso_codigo', '');
        $searched = $request->query->has('anyo_academico') || $request->query->has('curso_codigo');
        $result   = new SearchTasasFromUxxiResultReadModel([]);
        $error    = null;
        try {
            $pagination = TasaImportPage::fromArray($request->query->all());
        } catch (\InvalidArgumentException $exception) {
            $pagination = new TasaImportPage();
            $error = 'backoffice.tasas.messages.import_pagination_invalid';
        }

        if ($searched && $error === null)
        {
            $searchResult = $this->search->execute(new SearchTasasFromUxxiCommand($year, $course, $pagination));
            if ($searchResult->isFailure()) {
                $error = $searchResult->getMessage();
            } else {
                $result = $searchResult->getData();
            }
        }

        return $this->render('@backoffice/pages/tasa/import/index.html.twig', [
            'anyoAcademico' => $year,
            'cursoCodigo' => $course,
            'searched' => $searched,
            'searchResult' => $result,
            'error' => $error,
            'pagination' => $pagination,
        ]);
    }
}
