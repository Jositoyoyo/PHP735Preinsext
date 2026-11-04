<?php

namespace Backoffice\Application\UseCase\Curso\Delete;

use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class DeleteCursoUseCase
{
    /** @var CursoRepositoryInterface */
    private $cursos;

    public function __construct(CursoRepositoryInterface $cursos)
    {
        $this->cursos = $cursos;
    }

    public function execute(DeleteCursoCommand $command): Result
    {
        $curso = $this->cursos->findOneByCodnum($command->getCodnum());
        if ($curso === null) {
            return Result::badRequest('backoffice.cursos.messages.not_found');
        }

        try {
            $this->cursos->delete($curso);
        } catch (\Throwable $exception) {
            return Result::badRequest('backoffice.cursos.messages.delete_failed');
        }

        return Result::ok($curso);
    }
}
