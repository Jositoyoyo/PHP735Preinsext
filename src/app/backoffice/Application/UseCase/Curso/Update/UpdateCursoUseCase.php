<?php

namespace Backoffice\Application\UseCase\Curso\Update;

use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoSemanaInvalidaException;
use Backoffice\Domain\Repository\Curso\CursoTipoInvalidoException;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Backoffice\Application\UseCase\Curso\CursoValidation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UpdateCursoUseCase
{

    /** @var CursoRepositoryInterface */
    private $cursos;
    /** @var ValidatorInterface */
    private $validator;
    /** @var UimpRepositoryInterface */
    private $uimp;
    /** @var TipoCursoRepositoryInterface */
    private $tipoCursos;

    public function __construct(CursoRepositoryInterface $cursos, ValidatorInterface $validator, UimpRepositoryInterface $uimp, TipoCursoRepositoryInterface $tipoCursos)
    {
        $this->cursos = $cursos;
        $this->validator = $validator;
        $this->uimp = $uimp;
        $this->tipoCursos = $tipoCursos;
    }

    public function execute(string $codnum, UpdateCursoCommand $command): Result
    {
        
        $curso = $this->cursos->findOneByCodnum($codnum);
        if ($curso === null) {
            return Result::badRequest('backoffice.cursos.messages.not_found');
        }

        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return CursoValidation::invalid($violations);
        }
        
        if (!preg_match('/^[0-9]+$/D', $command->numSemanas) || $this->uimp->findSemanaByNumeroIncludingInactive($command->numSemanas) === null) {
            return CursoValidation::invalidWeeks();
        }

        $tipoCurso = preg_match('/^[0-9]+$/D', $command->tipoCodnum)
            ? $this->tipoCursos->findOneByCodNum($command->tipoCodnum) : null;
        if ($tipoCurso === null || $tipoCurso->getAnyAnyaca() !== $command->anyAnyaca) {
            return CursoValidation::invalidType();
        }

        $curso = $curso->actualizar(
            $command->codalf,
            $command->nomes,
            $command->nomen,
            $command->desces,
            $command->descen,
            $command->centro,
            $command->anyAnyaca,
            $tipoCurso->getTipoCodalf(),
            $command->fechaInicio,
            $command->fechaFin,
            $command->numhor,
            $command->numSemanas,
            $command->mes,
            $command->anio,
            $tipoCurso->getCodnum()
        );

        try {
            $this->cursos->update($curso);
        } catch (\Throwable $exception) {
             return Result::error('backoffice.cursos.messages.error');
        }

        return Result::ok($curso);
    }
}
