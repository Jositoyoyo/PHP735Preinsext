<?php

namespace Backoffice\Application\UseCase\Curso\Get;

use Backoffice\Application\Abstractions\Persistence\Curso\CursoDetailRepositoryInterface;

use Base\Shared\Application\Result\Result;

class GetCursoUseCase
{
    /** @var CursoDetailRepositoryInterface */
    private $cursos;

    public function __construct(CursoDetailRepositoryInterface $cursos)
    {
        $this->cursos = $cursos;
    }

    public function execute(string $codnum): Result
    {
        $curso = $this->cursos->findByCodnum($codnum);
        if ($curso === null) {
            return Result::badRequest('backoffice.cursos.messages.not_found');
        }

        return Result::ok($curso);
    }
}
