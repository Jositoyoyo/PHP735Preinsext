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

    public function execute(string $solicitudCodnum, ?string $cursoCodalf): Result
    {

        if ($solicitudCodnum === '' || $cursoCodalf === '') 
        {
            return Result::badRequest('app.solicitudes.form.messages.curso_code_required');
        }

        $solicitud = $this->solicitudes->findByCodnum($solicitudCodnum);
        if ($solicitud === null) {
            return Result::notFound('app.solicitudes.form.messages.not_found');
        }

        $curso = $this->cursos->findOneByCodalfAndAnyoAcademico($cursoCodalf, $solicitud->getAnyoAcademico());
        if ($curso === null) {
            return Result::notFound('app.solicitudes.form.messages.curso_not_found');
        }

        $this->solicitudes->assignCurso($solicitudCodnum, $cursoCodalf);

        return Result::ok();

    }
}
