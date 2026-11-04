<?php

namespace Backoffice\Application\UseCase\TipoCurso\Get;

use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoDetailRepositoryInterface;

use Base\Shared\Application\Result\Result;

class GetTipoCursoUseCase
{
    /** @var TipoCursoDetailRepositoryInterface */
    private $tiposCurso;

    public function __construct(TipoCursoDetailRepositoryInterface $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }

    public function execute(string $codnum): Result
    {
        $tipoCurso = $this->tiposCurso->findByCodnum($codnum);
        if ($tipoCurso === null) {
            return Result::badRequest('backoffice.tipos_curso.messages.not_found');
        }

        return Result::ok($tipoCurso);
    }
}
