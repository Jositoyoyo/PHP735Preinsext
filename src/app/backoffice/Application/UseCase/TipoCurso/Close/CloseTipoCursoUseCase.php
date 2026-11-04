<?php

namespace Backoffice\Application\UseCase\TipoCurso\Close;

use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class CloseTipoCursoUseCase
{
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;

    public function __construct(TipoCursoRepositoryInterface $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }

    public function execute(CloseTipoCursoCommand $command): Result
    {
        $tipoCurso = $this->tiposCurso->findOneByCodNum($command->getCodnum());
        if ($tipoCurso === null) {
            return Result::badRequest('backoffice.tipos_curso.messages.not_found');
        }

        $this->tiposCurso->close($tipoCurso);

        return Result::ok($tipoCurso);
    }
}
