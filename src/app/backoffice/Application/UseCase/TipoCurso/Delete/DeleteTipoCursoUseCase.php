<?php

namespace Backoffice\Application\UseCase\TipoCurso\Delete;

use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class DeleteTipoCursoUseCase
{
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;

    public function __construct(TipoCursoRepositoryInterface $tiposCurso)
    {
        $this->tiposCurso = $tiposCurso;
    }

    public function execute(DeleteTipoCursoCommand $command): Result
    {
        $tipoCurso = $this->tiposCurso->findOneByCodNum($command->getCodnum());
        if ($tipoCurso === null) {
            return Result::badRequest('backoffice.tipos_curso.messages.not_found');
        }

        try {
            $this->tiposCurso->delete($tipoCurso);
            if ($this->tiposCurso->findOneByCodNum($command->getCodnum()) !== null) {
                return Result::badRequest('backoffice.tipos_curso.messages.delete_failed');
            }
        } catch (\Throwable $exception) {
            return Result::badRequest('backoffice.tipos_curso.messages.delete_failed');
        }

        return Result::ok($tipoCurso);
    }
}
