<?php

namespace Backoffice\Application\UseCase\Curso\Create;

use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoActivoConfigurationException;
use Base\Shared\Application\Result\Result;
use Backoffice\Application\UseCase\Curso\CursoValidation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateCursoUseCase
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

    public function execute(CreateCursoCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return CursoValidation::invalid($violations);
        }

        $curso = Curso::add(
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
            $this->cursos->insert($curso);
        } catch (CursoActivoConfigurationException $exception) {
            return Result::error('backoffice.cursos.messages.active_configuration_error');
        }

        return Result::ok($curso);
    }
}
