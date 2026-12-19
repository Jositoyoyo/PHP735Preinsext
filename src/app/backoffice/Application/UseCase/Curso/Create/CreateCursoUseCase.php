<?php

namespace Backoffice\Application\UseCase\Curso\Create;

use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoActivoConfigurationException;
use Backoffice\Domain\Repository\Curso\CursoSemanaInvalidaException;
use Backoffice\Domain\Repository\Curso\CursoTipoInvalidoException;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Backoffice\Application\UseCase\Curso\CursoValidation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateCursoUseCase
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

    public function execute(CreateCursoCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return CursoValidation::invalid($violations);
        }
        if (!preg_match('/^[0-9]+$/D', $command->numSemanas) || $this->uimp->findSemanaByNumeroIncludingInactive($command->numSemanas) === null) {
            return CursoValidation::invalidWeeks();
        }

        $tipoCurso = $this->tipoCursos->findByTipoAndAnyo($command->tipoCodalf, $command->anyAnyaca);
        if ($tipoCurso === null || !ctype_digit((string) $tipoCurso->getCodnum())) {
            return CursoValidation::invalidType();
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
            $command->anio,
            $tipoCurso->getCodnum()
        );

        try {
            $this->cursos->insert($curso);
        } catch (CursoSemanaInvalidaException $exception) {
            return CursoValidation::invalidWeeks();
        } catch (CursoTipoInvalidoException $exception) {
            return CursoValidation::invalidType();
        } catch (CursoActivoConfigurationException $exception) {
            return Result::error('backoffice.cursos.messages.active_configuration_error');
        }

        return Result::ok($curso);
    }
}
