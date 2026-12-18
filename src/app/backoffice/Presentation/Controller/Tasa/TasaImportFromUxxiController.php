<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\ImportTasasFromUxxiCommand;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\ImportTasasFromUxxiUseCase;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\TasaImportPage;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TasaImportFromUxxiController extends BaseController
{
    /** @var ImportTasasFromUxxiUseCase */ 
    private $useCase;

    public function __construct(ImportTasasFromUxxiUseCase $useCase)
    {
        $this->useCase = $useCase;
    }
    public function __invoke(Request $request): Response
    {
        
        if (!$this->isSuperUser())
        {
            $this->flashBag('danger', 'backoffice.tasas.messages.forbidden');
            return $this->redirect('backoffice/panel');
        }

        if (!$this->handleCsrfToken($request)) {
            $this->flashBag('danger', 'backoffice.tasas.messages.csrf_invalid');

            return $this->redirect('backoffice/tasas/importar');
        }

        $year     = (string) $request->request->get('anyo_academico', '');
        if ($year === '' || $year !== (string) $this->getSessionService()->getSelectedPeriodoAnyoAcademico()) {
            $this->flashBag('danger', 'backoffice.tasas.messages.import_filter_invalid');
            return $this->redirect('backoffice/tasas/importar');
        }
        $course   = (string) $request->request->get('curso_codigo', '');
        $selected = $request->request->all('selected');
        $concept  = (string) $request->request->get('concepto_presupuesto', '');
        try {
            $pagination = TasaImportPage::fromArray($request->request->all());
        } catch (\InvalidArgumentException $exception) {
            $this->flashBag('danger', 'backoffice.tasas.messages.import_pagination_invalid');
            return $this->redirect('backoffice/tasas/importar');
        }
        $filters = ['anyo_academico' => $year, 'curso_codigo' => $course, 'page' => $pagination->page, 'limit' => $pagination->limit, 'sort' => $pagination->sort, 'direction' => $pagination->direction];
        
        $result = $this->useCase->execute(
            new ImportTasasFromUxxiCommand(
                $year,
                $course,
                $selected,
                $concept,
                'GENERAL',
                $pagination
            )
        );
        
        if ($result->isFailure()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/tasas/importar', $filters);
        }

        $summary = $result->getData();

        $message = $this->translator('backoffice.tasas.messages.imported', [
            '%read%'      => $summary->getTotalLeidas(), 
            '%created%'   => $summary->getTotalCreadas(), 
            '%updated%'   => $summary->getTotalActualizadas(), 
            '%unchanged%' => $summary->getTotalSinCambios(), 
            '%errors%'    => $summary->getTotalConError()]
        );

        $this->flashBag($summary->getTotalConError() > 0 ? 'warning' : 'success', $message);

        foreach (array_slice($summary->getErrores(), 0, 5) as $error) 
        {
            $this->flashBag('warning', sprintf('%s / %s: %s', $error->getUxxiId(), $error->getCursoCodigo(), $this->translator($error->getMensaje())));
        }

        return $this->redirect('backoffice/tasas/importar', $filters);
        
    }
}
