<?php

namespace Backoffice\Application\UseCase\Curso\ImportPlanesPreins;

use Backoffice\Application\ReadModel\Plan\PlanReadModel;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uxxi\UxxiRepositoryInterface;
use Base\Shared\Application\Result\Result;

class SearchPlanesUseCase
{
    
    /** @var PeriodoRepositoryInterface */
    private $periodos;
    /** @var UxxiRepositoryInterface */
    private $planes;
    /** @var TipoCursoRepositoryInterface */
    private $tipos;

    public function __construct(PeriodoRepositoryInterface $periodos, UxxiRepositoryInterface $planes, TipoCursoRepositoryInterface $tipos)
    {
        $this->periodos = $periodos;
        $this->planes = $planes;
        $this->tipos = $tipos;
    }

    public function getCourseTypes(string $year): array
    {
        return array_values(array_filter($this->tipos->findAll(), static function ($tipo) use ($year): bool {
            return $tipo->getAnyAnyaca() === $year;
        }));
    }

    public function execute(string $periodId, string $code, string $courseType = ''): Result
    {
        $code = trim($code);
        if (strlen($code) > 4) {
            return Result::badRequest('backoffice.cursos.import.invalid_code');
        }
        $period = $this->periodos->findById($periodId);
        if ($period === null || trim($period->getAnyoAcademico()) === '') {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }
        $types = [];
        foreach ($this->getCourseTypes($period->getAnyoAcademico()) as $tipo) {
            $typeCode = trim((string) $tipo->getTipoCodalf());
            if ($typeCode !== '') {
                if (isset($types[$typeCode])) {
                    $types[$typeCode]['ambiguous'] = true;
                } else {
                    $types[$typeCode] = ['active' => $tipo->isActivo(), 'ambiguous' => false];
                }
            }
        }
        $courseType = trim($courseType);
        if ($courseType !== '' && !array_key_exists($courseType, $types)) {
            return Result::badRequest('backoffice.cursos.import.invalid_type');
        }
        $items = [];
        foreach ($this->planes->findByYearAndCode($period->getAnyoAcademico(), $code !== '' ? $code : null) as $plan) {
            $typeCode = (string) $plan->getTipoCodalf();
            if ($courseType !== '' && $typeCode !== $courseType) {
                continue;
            }
            $id = self::selectionId($plan);
            $start = $plan->getFechaInicio();
            $end = $plan->getFechaFin();
            $selectable = $plan->getCodalf() !== null && $plan->getCodalf() !== ''
                && isset($types[$typeCode]) && !$types[$typeCode]['ambiguous'] && $start !== null && $end !== null && $start <= $end;
            if (isset($items[$id])) {
                $items[$id]['selectable'] = false;
                $items[$id]['reason'] = 'backoffice.cursos.import.ambiguous';
                continue;
            }
            $items[$id] = ['id' => $id, 'plan' => $plan, 'selectable' => $selectable,
                'reason' => $selectable ? '' : (!isset($types[$typeCode]) ? 'backoffice.cursos.import.missing_type' : ($types[$typeCode]['ambiguous'] ? 'backoffice.cursos.import.ambiguous_type' : 'backoffice.cursos.import.unavailable')),
                'warning' => $selectable && !$types[$typeCode]['active'] ? 'backoffice.cursos.import.inactive_type' : ''];
        }
        return Result::ok(['year' => $period->getAnyoAcademico(), 'items' => array_values($items)]);
    }

    public static function selectionId(PlanReadModel $plan): string
    {
        return hash('sha256', serialize($plan));
    }
}
