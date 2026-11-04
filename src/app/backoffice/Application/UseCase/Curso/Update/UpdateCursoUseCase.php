<?php

namespace Backoffice\Application\UseCase\Curso\Update;

use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UpdateCursoUseCase
{
    /** @var CursoRepositoryInterface */
    private $cursos;

    /** @var ValidatorInterface */
    private $validator;

    public function __construct(CursoRepositoryInterface $cursos, ValidatorInterface $validator)
    {
        $this->cursos = $cursos;
        $this->validator = $validator;
    }

    public function execute(string $codnum, UpdateCursoCommand $command): Result
    {
        $current = $this->cursos->findOneByCodnum($codnum);
        if ($current === null) {
            return Result::badRequest('backoffice.cursos.messages.not_found');
        }

        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $curso = Curso::create(
            $codnum,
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

        $this->cursos->update($curso);

        return Result::ok($curso);
    }
}
