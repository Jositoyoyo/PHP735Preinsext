<?php

namespace Backoffice\Application\UseCase\Curso\Delete;

use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use Base\Shared\Application\Result\Result;

class DeleteCursoUseCase
{
    /** @var CursoRepositoryInterface */
    private $cursos;
    /** @var SolicitudRepositoryInterface */
    private $solicitudes;

    public function __construct(CursoRepositoryInterface $cursos, SolicitudRepositoryInterface $solicitudes)
    {
        $this->cursos = $cursos;
        $this->solicitudes = $solicitudes;
    }

    public function execute(DeleteCursoCommand $command): Result
    {

        $curso = $this->cursos->findOneByCodnum($command->getCodnum());
        if ($curso === null) {
            return Result::badRequest('backoffice.cursos.messages.not_found');
        }

        if ($this->solicitudes->existsByCursoCodnum($command->getCodnum())) {
            return Result::badRequest('backoffice.cursos.messages.has_solicitudes');
        }

        try {
            $this->cursos->delete($curso);
        } catch (\Throwable $exception) {
            return Result::badRequest('backoffice.cursos.messages.delete_failed');
        }

        return Result::ok($curso);
    }
}
