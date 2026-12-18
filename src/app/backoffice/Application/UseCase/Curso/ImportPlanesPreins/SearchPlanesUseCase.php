<?php

namespace Backoffice\Application\UseCase\Curso\ImportPlanesPreins;

use Backoffice\Application\ReadModel\Plan\PlanReadModel;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uxxi\UxxiRepositoryInterface;
use Base\Shared\Application\Result\Result;

class SearchPlanesUseCase
{
    private $periodos;
    private $planes;
    private $tipos;

    public function __construct(PeriodoRepositoryInterface $periodos, UxxiRepositoryInterface $planes, TipoCursoRepositoryInterface $tipos)
    {
        $this->periodos = $periodos;
        $this->planes = $planes;
        $this->tipos = $tipos;
    }

    public function execute(string $periodId, string $code): Result
    {
        $code = trim($code);
        if (strlen($code) > 4) {
            return Result::badRequest('backoffice.cursos.import.invalid_code');
        }
        $period = $this->periodos->findById($periodId);
        if ($period === null || trim($period->getAnyoAcademico()) === '') {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }
        $active = [];
        foreach ($this->tipos->findActive() as $tipo) {
            $active[(string) $tipo->getTipoCodalf()] = true;
        }
        $items = [];
        foreach ($this->planes->findByYearAndCode($period->getAnyoAcademico(), $code !== '' ? $code : null) as $plan) {
            $id = self::selectionId($plan);
            $start = $plan->getFechaInicio();
            $end = $plan->getFechaFin();
            $selectable = $plan->getCodalf() !== null && $plan->getCodalf() !== ''
                && isset($active[(string) $plan->getTipoCodalf()]) && $start !== null && $end !== null && $start <= $end;
            if (isset($items[$id])) {
                $items[$id]['selectable'] = false;
                $items[$id]['reason'] = 'backoffice.cursos.import.ambiguous';
                continue;
            }
            $items[$id] = ['id' => $id, 'plan' => $plan, 'selectable' => $selectable,
                'reason' => $selectable ? '' : 'backoffice.cursos.import.unavailable'];
        }
        return Result::ok(['year' => $period->getAnyoAcademico(), 'items' => array_values($items)]);
    }

    public static function selectionId(PlanReadModel $plan): string
    {
        return hash('sha256', serialize($plan));
    }
}
