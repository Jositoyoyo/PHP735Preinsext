<?php

namespace Backoffice\Application\UseCase\Curso\Truncate;

use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class TruncateCursosUseCase
{
    /** @var CursoRepositoryInterface */
    private $cursos;

    public function __construct(CursoRepositoryInterface $cursos)
    {
        $this->cursos = $cursos;
    }

    public function execute(TruncateCursosCommand $command): Result
    {
        try {
            foreach ($this->cursos->findAll() as $curso) {
                $this->cursos->delete($curso);
            }
        } catch (\Throwable $exception) {
            return Result::badRequest('backoffice.cursos.messages.truncate_failed');
        }

        return Result::ok();
    }
}
