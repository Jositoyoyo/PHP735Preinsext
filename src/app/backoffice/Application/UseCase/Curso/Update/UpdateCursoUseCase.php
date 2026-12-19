<?php

namespace Backoffice\Application\UseCase\Curso\Update;

use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoSemanaInvalidaException;
use Backoffice\Domain\Repository\Curso\CursoTipoInvalidoException;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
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

    public function __construct(CursoRepositoryInterface $cursos, ValidatorInterface $validator, UimpRepositoryInterface $uimp)
    {
        $this->cursos = $cursos;
        $this->validator = $validator;
        $this->uimp = $uimp;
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

        $curso::update( // TODO => Implementar el método update en la entidad de dominio Curso
            $command->codalf,
            $command->nomes,
            $command->nomen,
            $command->desces,
            $command->descen,
            $command->centro,
            $command->anyAnyaca,
            $command->tipoCodalf,
            $command->fechaInicio,
            $command->fechaFin,
            $command->numhor,
            $command->numSemanas,
            $command->mes,
            $command->anio
        );  

        try {
            $this->cursos->update($curso);
        } catch (CursoSemanaInvalidaException $exception) {
            return CursoValidation::invalidWeeks();
        } catch (CursoTipoInvalidoException $exception) {
            return CursoValidation::invalidType();
        }

        return Result::ok($curso);
    }
}
