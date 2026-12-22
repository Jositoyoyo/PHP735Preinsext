<?php

namespace Backoffice\Application\UseCase\Solicitud\AssignCurso;

use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use Base\Shared\Application\Result\Result;

class AssignSolicitudCursoUseCase
{

    /** @var SolicitudRepositoryInterface */
    private $solicitudes;
    /** @var CursoRepositoryInterface */
    private $cursos;

    public function __construct(SolicitudRepositoryInterface $solicitudes, CursoRepositoryInterface $cursos)
    {
        $this->solicitudes = $solicitudes;
        $this->cursos = $cursos;
    }

    public function execute(?string $solicitudCodnum, ?string $cursoCodnum): Result
    {
        
        $solicitudCodnum = trim((string) $solicitudCodnum);
        if ($cursoCodnum === null) {
            return Result::badRequest('app.solicitudes.form.messages.curso_code_required');
        }
        $cursoCodnum = trim($cursoCodnum);
        if ($cursoCodnum !== '' && !preg_match('/^[0-9]+$/D', $cursoCodnum)) {
            return Result::badRequest('app.solicitudes.form.messages.curso_code_required');
        }
        $solicitud = $solicitudCodnum === '' ? null : $this->solicitudes->findByCodnum($solicitudCodnum);
        if ($solicitud === null) {
            return Result::notFound('app.solicitudes.form.messages.not_found');
        }
        if ($cursoCodnum !== '') {
            $curso = $this->cursos->findOneByCodnum($cursoCodnum);
            if (!$curso) {
                return Result::notFound('app.solicitudes.form.messages.curso_not_found');
            }
            $year = trim((string) $solicitud->getAnyoAcademico());
            $type = trim((string) $solicitud->getTipoCodnum());
            if ($year === '' || $type === '' || !$curso->isActivo()
                || trim((string) $curso->getAnyAnyaca()) !== $year
                || trim((string) $curso->getTipoCursoCodnum()) !== $type) {
                return Result::invalid('app.solicitudes.form.messages.curso_not_eligible');
            }
        }
        try {
            $this->solicitudes->assignCurso($solicitudCodnum, $cursoCodnum === '' ? null : $cursoCodnum);
        } catch (\Throwable $exception) {
            return Result::error('app.solicitudes.form.messages.curso_assign_failed');
        }

        return Result::ok();

    }

    public function availableCourses(?string $year, ?string $type): array
    {
        $year = trim((string) $year);
        $type = trim((string) $type);
        return $year === '' || $type === '' ? [] : $this->cursos->findActiveByAnyoAndTipo($year, $type);
    }
}
