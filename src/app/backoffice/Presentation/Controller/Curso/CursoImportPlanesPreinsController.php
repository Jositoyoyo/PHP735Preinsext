<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsCommand;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsUseCase;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\SearchPlanesUseCase;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPersistenceException;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Psr\Log\LoggerInterface;

class CursoImportPlanesPreinsController extends BaseController
{
    
    /** @var ImportPlanesPreinsUseCase */
    private $importarPlanesPreinsUseCase;
    private $search;
    private $logger;

    public function __construct(ImportPlanesPreinsUseCase $importarPlanesPreinsUseCase, SearchPlanesUseCase $search, LoggerInterface $logger)
    {
        $this->importarPlanesPreinsUseCase = $importarPlanesPreinsUseCase;
        $this->search = $search;
        $this->logger = $logger;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.cursos.messages.forbidden');
            return $this->redirect('backoffice/cursos');
        }

        $periodoCodnum = trim((string) $request->attributes->get('periodoCodnum', ''));
        $session = $this->getSessionService();
        if ($periodoCodnum === '' || $periodoCodnum !== (string) $session->getSessionData()->getSelectedPeriodoCodnum()) {
            $this->flashBag('danger', 'backoffice.periodos.messages.not_found');
            return $this->redirect('backoffice/cursos');
        }

        $year = (string) $session->getSelectedPeriodoAnyoAcademico();
        if ($year === '') {
            $this->flashBag('danger', 'backoffice.periodos.messages.not_found');
            return $this->redirect('backoffice/cursos');
        }

        if (!$request->isMethod('POST')) {
            $code = trim((string) $request->query->get('curso_codigo', ''));
            $searched = $request->query->has('curso_codigo');
            try {
                $result = $searched ? $this->search->execute($periodoCodnum, $code) : null;
            } catch (\Throwable $exception) {
                $this->logger->error('Course import search failed', ['exception_type' => get_class($exception), 'error_code' => $exception->getCode()]);
                $result = Result::error('backoffice.cursos.import.search_failed');
            }
            if ($result !== null && $result->isSuccess() && $result->getData()['year'] !== $year) {
                $this->flashBag('danger', 'backoffice.cursos.import.period_changed');
                return $this->redirect('backoffice/cursos');
            }
            return $this->render('@backoffice/pages/curso/import/index.html.twig', [
                'periodoCodnum' => $periodoCodnum, 'anyoAcademico' => $year, 'cursoCodigo' => $code,
                'searched' => $searched, 'items' => $result !== null && $result->isSuccess() ? $result->getData()['items'] : [],
                'error' => $result !== null && $result->isFailure() ? $result->getMessage() : null,
            ]);
        }

        if (!$this->handleCsrfToken($request)) {
            $this->flashBag('danger', 'backoffice.tasas.messages.csrf_invalid');
            return $this->redirect('backoffice/cursos');
        }
        $data = $request->request->all();
        if (($data['anyo_academico'] ?? '') !== $year) {
            $this->flashBag('danger', 'backoffice.cursos.import.selection_invalid');
            return $this->redirect('backoffice/cursos');
        }
        $code = isset($data['curso_codigo']) && is_string($data['curso_codigo']) ? $data['curso_codigo'] : '';
        if (!isset($data['selected']) || !is_array($data['selected']) || $data['selected'] === []) {
            $this->flashBag('danger', 'backoffice.cursos.import.selection_required');
            return $this->redirect('backoffice/cursos/importar_planes_preins', ['periodoCodnum' => $periodoCodnum, 'curso_codigo' => $code]);
        }
        try {
            $result = $this->importarPlanesPreinsUseCase->execute(new ImportPlanesPreinsCommand($periodoCodnum, $code, $data['selected'], $year));
        } catch (\Throwable $exception) {
            $cause = $exception->getPrevious() ?: $exception;
            $this->logger->error('Course import failed', ['exception_type' => get_class($cause), 'error_code' => $cause->getCode(), 'persistence_started' => $exception instanceof ImportPlanesPersistenceException]);
            $this->flashBag('danger', $exception instanceof ImportPlanesPersistenceException
                ? 'backoffice.cursos.import.import_partial_failure'
                : 'backoffice.cursos.import.import_failure');
            return $this->redirect('backoffice/cursos/importar_planes_preins', ['periodoCodnum' => $periodoCodnum, 'curso_codigo' => $code]);
        }
        if ($result->getStatusCode() !== ResultCode::OK) {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/cursos/importar_planes_preins', ['periodoCodnum' => $periodoCodnum, 'curso_codigo' => $code]);
        }

        $data = (array) $result->getData();
        $message = $this->translator('backoffice.periodos.messages.imported', [
            '%created%' => (string) ($data['created'] ?? 0),
            '%skipped%' => (string) ($data['skipped'] ?? 0),
        ]);
        $this->flashBag('success', $message);

        return $this->redirect('backoffice/cursos');
    }
}
