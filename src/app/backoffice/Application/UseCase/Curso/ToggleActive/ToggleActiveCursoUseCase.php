<?php

namespace Backoffice\Application\UseCase\Curso\ToggleActive;

use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class ToggleActiveCursoUseCase
{
    /** @var CursoRepositoryInterface */
    private $cursos;

    public function __construct(CursoRepositoryInterface $cursos)
    {
        $this->cursos = $cursos;
    }

    public function execute(ToggleActiveCursoCommand $command): Result
    {
        $curso = $this->cursos->findOneByCodnum($command->getCodnum());
        if (!$curso) {
            return Result::badRequest('backoffice.cursos.messages.not_found');
        }

        if ($command->getAction() === 'activar') {
            $this->cursos->activate($curso);
            return Result::ok($curso, 'backoffice.cursos.messages.activated');
        }

        $this->cursos->deactivate($curso);
        return Result::ok($curso, 'backoffice.cursos.messages.deactivated');
    }
}
