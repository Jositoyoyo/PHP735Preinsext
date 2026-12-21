<?php

namespace Backoffice\Application\UseCase\Curso\ImportPlanesPreins;

use Base\Shared\Application\Result\Result;
use Backoffice\Application\Service\Plan\PlanPeriodoFormatter;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Uxxi\UxxiRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;

class ImportPlanesPreinsUseCase
{
    /** @var PeriodoRepositoryInterface */
    private $periodos;

    /** @var UxxiRepositoryInterface */
    private $planes;

    /** @var CursoRepositoryInterface */
    private $cursos;

    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;

    /** @var UimpRepositoryInterface */
    private $uimp;

    /** @var PlanPeriodoFormatter */
    private $planPeriodoFormatter;
    /** @var SearchPlanesUseCase */
    private $search;

    public function __construct(
        PeriodoRepositoryInterface $periodos,
        UxxiRepositoryInterface $planes,
        CursoRepositoryInterface $cursos,
        TipoCursoRepositoryInterface $tiposCurso,
        UimpRepositoryInterface $uimp,
        PlanPeriodoFormatter $planPeriodoFormatter,
        SearchPlanesUseCase $search
    ) {
        $this->periodos = $periodos;
        $this->planes = $planes;
        $this->cursos = $cursos;
        $this->tiposCurso = $tiposCurso;
        $this->uimp = $uimp;
        $this->planPeriodoFormatter = $planPeriodoFormatter;
        $this->search = $search;
    }

    public function execute(ImportPlanesPreinsCommand $command): Result
    {
        $periodoCodnum = $command->getPeriodoCodnum();
        $periodo = $this->periodos->findById($periodoCodnum);

        if (!$periodo) {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }

        $selected = $command->getSelected();
        if ($selected === []) {
            return Result::badRequest('backoffice.cursos.import.selection_required');
        }
        foreach ($selected as $id) {
            if (!is_string($id) || !preg_match('/^[a-f0-9]{64}$/D', $id)) {
                return Result::badRequest('backoffice.cursos.import.selection_invalid');
            }
        }
        if (count($selected) !== count(array_unique($selected))) {
            return Result::badRequest('backoffice.cursos.import.selection_invalid');
        }
        $searchResult = $this->search->execute($periodoCodnum, $command->getCourseCode(), $command->getCourseType());
        if ($searchResult->isFailure()) {
            return $searchResult;
        }
        if ($searchResult->getData()['year'] !== $command->getExpectedYear()) {
            return Result::badRequest('backoffice.cursos.import.period_changed');
        }
        $available = [];
        foreach ($searchResult->getData()['items'] as $item) {
            if ($item['selectable']) {
                $available[$item['id']] = $item['plan'];
            }
        }
        $planes = [];
        foreach ($selected as $id) {
            if (!isset($available[$id])) {
                return Result::badRequest('backoffice.cursos.import.selection_invalid');
            }
            $planes[] = $available[$id];
        }

        $tipoCursos = $this->search->getCourseTypes($periodo->getAnyoAcademico());

        if (!$tipoCursos) {
            return Result::badRequest('backoffice.cursos.import.no_types');
        }

        $tiposCursoDisponibles = $this->buildTiposCursoMap($tipoCursos);

        $meses   = $this->uimp->findAllMeses();
        $semanas = $this->uimp->findAllSemanas();

        $created = 0;
        $skipped = 0;
        $failures = [];
        $prepared = [];

        foreach ($planes as $plan) 
        {
            $tipoCodalf = $plan->getTipoCodalf();

            if ($tipoCodalf && isset($tiposCursoDisponibles[$tipoCodalf]) && count($tiposCursoDisponibles[$tipoCodalf]) > 1) {
                $failures[] = $this->failure($plan->getCodalf(), new \RuntimeException('Ambiguous course type.'));
                continue;
            }
            if (!$tipoCodalf || !isset($tiposCursoDisponibles[$tipoCodalf])) {
                $failures[] = $this->failure($plan->getCodalf(), new \RuntimeException('Missing course type.'));
                continue;
            }
            $tipoCursoCodnum = (string) $tiposCursoDisponibles[$tipoCodalf][0]->getCodnum();
            if (!ctype_digit($tipoCursoCodnum)) {
                $failures[] = $this->failure($plan->getCodalf(), new \RuntimeException('Invalid course type identifier.'));
                continue;
            }

            if (!$this->planHasValidDates($plan)) {
                $failures[] = $this->failure($plan->getCodalf(), new \RuntimeException('Invalid course dates.'));
                continue;
            }

            try {
                $rangos = $this->buildRangos($plan, $tipoCodalf, $semanas, $meses);
                if ($rangos === []) {
                    throw new \RuntimeException('No importable course ranges.');
                }
            } catch (\Throwable $exception) {
                $failures[] = $this->failure($plan->getCodalf(), $exception);
                continue;
            }
            $prepared[] = ['plan' => $plan, 'tipo' => $tipoCodalf, 'tipo_codnum' => $tipoCursoCodnum, 'rangos' => $rangos];
        }

        foreach ($prepared as $item) {
            $plan = $item['plan'];
            $tipoCodalf = $item['tipo'];
            foreach ($item['rangos'] as $rango) {
                try {
                    $numSemanas = (string) $rango->num_semanas;
                    $mes = (string) $rango->mes;
                    $anio = (string) $rango->anio;

                    if ($this->cursos->existsByImportKey(
                        $plan->getCodalf(),
                        $numSemanas,
                        $mes,
                        $anio,
                        $plan->getAnyAnyaca(),
                        $item['tipo_codnum']
                    )) {
                        $skipped++;
                        continue;
                    }

                    $descripciones = $this->planPeriodoFormatter->descripcionesCurso($rango->fecha_inicio, $rango->fecha_fin, $meses);
                    if ($descripciones === null) {
                        throw new \RuntimeException('Unable to generate course descriptions.');
                    }

                    $curso = Curso::create(
                        null,
                        $plan->getCodalf(),
                        $rango->nomes,
                        $rango->nomen,
                        $descripciones['desces'],
                        $descripciones['descen'],
                        $plan->getCentro(),
                        $plan->getAnyAnyaca(),
                        $plan->getTipoCodalf(),
                        $rango->fecha_inicio,
                        $rango->fecha_fin,
                        $plan->getNumhor(),
                        $numSemanas,
                        $mes,
                        $anio,
                        null, null, null, null, null, $item['tipo_codnum']
                    );

                    $this->cursos->insert($curso);
                    $created++;
                } catch (\Throwable $exception) {
                    $failures[] = $this->failure($plan->getCodalf(), $exception);
                }
            }
        }

        return Result::ok([
            'created' => $created,
            'skipped' => $skipped,
            'failures' => $failures,
            'periodo' => $periodoCodnum,
            'any_anyaca' => $periodo->getAnyoAcademico(),
        ]);
    }

    private function failure(?string $code, \Throwable $exception): array
    {
        $oracleCodes = [];
        for ($cause = $exception; $cause !== null; $cause = $cause->getPrevious()) {
            preg_match_all('/\bORA-\d{5}\b/', $cause->getMessage(), $matches);
            $oracleCodes = array_merge($oracleCodes, $matches[0]);
        }
        return ['code' => (string) $code, 'oracle_codes' => array_values(array_unique($oracleCodes))];
    }

    private function buildTiposCursoMap(array $tipoCursos): array
    {
        $tiposCursoActivos = [];

        foreach ($tipoCursos as $tipoCurso) {
            $tipoCodalf = $tipoCurso->getTipoCodalf();

            if ($tipoCodalf) {
                $tiposCursoActivos[$tipoCodalf][] = $tipoCurso;
            }
        }

        return $tiposCursoActivos;
    }

    private function planHasValidDates($plan): bool
    {
        if ($plan->getFechaInicio() === null || $plan->getFechaFin() === null) {
            return false;
        }

        return $plan->getFechaInicio() <= $plan->getFechaFin();
    }

    private function buildRangos($plan, string $tipoCodalf, array $semanas, array $meses): array
    {
        if ($tipoCodalf === '51') {
            return $this->planPeriodoFormatter->formatear($plan, $semanas, $meses);
        }

        return $this->planPeriodoFormatter->formatearSimple($plan, $meses);
    }
}
