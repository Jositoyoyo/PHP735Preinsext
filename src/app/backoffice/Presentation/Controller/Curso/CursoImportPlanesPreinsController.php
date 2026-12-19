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
    /** @var SearchPlanesUseCase */
    private $search;
    /** @var LoggerInterface */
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
            $courseType = trim((string) $request->query->get('tipo_curso', ''));
            $searched = $request->query->has('curso_codigo');
            try {
                $types = $this->search->getCourseTypes($year);
                $result = $searched ? $this->search->execute($periodoCodnum, $code, $courseType) : null;
            } catch (\Throwable $exception) {
                $types = [];
                $this->logger->error('Course import search failed', ['exception_type' => get_class($exception), 'error_code' => $exception->getCode()]);
                $result = Result::error('backoffice.cursos.import.search_failed');
            }
            if ($result !== null && $result->isSuccess() && $result->getData()['year'] !== $year) {
                $this->flashBag('danger', 'backoffice.cursos.import.period_changed');
                return $this->redirect('backoffice/cursos');
            }
            return $this->render('@backoffice/pages/curso/import/index.html.twig', [
                'periodoCodnum' => $periodoCodnum, 'anyoAcademico' => $year, 'cursoCodigo' => $code,
                'courseType' => $courseType, 'courseTypes' => $types,
                'searched' => $searched, 'items' => $result !== null && $result->isSuccess() ? $result->getData()['items'] : [],
                'error' => $result !== null && $result->isFailure() ? $result->getMessage() : null,
            ]);
        }

        if (!$this->handleCsrfToken($request)) {
            $this->flashBag('danger', 'backoffice.tasas.messages.csrf_invalid');
            return $this->redirect('backoffice/cursos');
        }
        $data = $request->request->all();
        if (isset($data['tipo_curso']) && !is_string($data['tipo_curso'])) {
            $this->flashBag('danger', 'backoffice.cursos.import.invalid_type');
            return $this->redirect('backoffice/cursos');
        }
        if (($data['anyo_academico'] ?? '') !== $year) {
            $this->flashBag('danger', 'backoffice.cursos.import.selection_invalid');
            return $this->redirect('backoffice/cursos');
        }
        $code = isset($data['curso_codigo']) && is_string($data['curso_codigo']) ? $data['curso_codigo'] : '';
        $courseType = isset($data['tipo_curso']) && is_string($data['tipo_curso']) ? $data['tipo_curso'] : '';
        if (!isset($data['selected']) || !is_array($data['selected']) || $data['selected'] === []) {
            $this->flashBag('danger', 'backoffice.cursos.import.selection_required');
            return $this->redirect('backoffice/cursos/importar_planes_preins', ['periodoCodnum' => $periodoCodnum, 'curso_codigo' => $code, 'tipo_curso' => $courseType]);
        }
        try {
            $result = $this->importarPlanesPreinsUseCase->execute(new ImportPlanesPreinsCommand($periodoCodnum, $code, $data['selected'], $year, $courseType));
        } catch (\Throwable $exception) {
            $cause = $exception->getPrevious() ?: $exception;
            $this->logger->error('Course import failed', ['exception_type' => get_class($cause), 'error_code' => $cause->getCode(), 'persistence_started' => $exception instanceof ImportPlanesPersistenceException]);
            $this->flashBag('danger', $exception instanceof ImportPlanesPersistenceException
                ? 'backoffice.cursos.import.import_partial_failure'
                : 'backoffice.cursos.import.import_failure');
            return $this->redirect('backoffice/cursos/importar_planes_preins', ['periodoCodnum' => $periodoCodnum, 'curso_codigo' => $code, 'tipo_curso' => $courseType]);
        }
        if ($result->getStatusCode() !== ResultCode::OK) {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/cursos/importar_planes_preins', ['periodoCodnum' => $periodoCodnum, 'curso_codigo' => $code, 'tipo_curso' => $courseType]);
        }

        $data = (array) $result->getData();
        $failures = $data['failures'] ?? [];
        if ($failures !== []) {
            foreach ($failures as $failure) {
                $this->logger->warning('Course import item failed', ['course_code' => $failure['code'], 'oracle_codes' => $failure['oracle_codes']]);
            }
            $codes = array_values(array_unique(array_column($failures, 'code')));
            $message = $this->translator('backoffice.cursos.import.import_results_with_errors', [
                '%created%' => (string) ($data['created'] ?? 0),
                '%skipped%' => (string) ($data['skipped'] ?? 0),
                '%failed%' => (string) count($failures),
                '%codes%' => implode(', ', $codes),
            ]);
            $this->flashBag('warning', $message);
            return $this->redirect('backoffice/cursos/importar_planes_preins', ['periodoCodnum' => $periodoCodnum, 'curso_codigo' => $code, 'tipo_curso' => $courseType]);
        }
        $message = $this->translator('backoffice.periodos.messages.imported', [
            '%created%' => (string) ($data['created'] ?? 0),
            '%skipped%' => (string) ($data['skipped'] ?? 0),
        ]);
        $this->flashBag('success', $message);

        return $this->redirect('backoffice/cursos');
    }
}
