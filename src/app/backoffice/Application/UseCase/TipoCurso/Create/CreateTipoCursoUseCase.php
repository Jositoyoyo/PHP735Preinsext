<?php

namespace Backoffice\Application\UseCase\TipoCurso\Create;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Domain\Repository\TipoCurso\InvalidTipoCursoReferenceException;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Application\UseCase\TipoCurso\TipoCursoValidation;
use Base\Shared\Application\Result\Result;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateTipoCursoUseCase
{
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;

    /** @var ValidatorInterface */
    private $validator;
    /** @var PeriodoRepositoryInterface */
    private $periodos;
    public function __construct(TipoCursoRepositoryInterface $tiposCurso, ValidatorInterface $validator, PeriodoRepositoryInterface $periodos)
    {
        $this->tiposCurso = $tiposCurso;
        $this->validator = $validator;
        $this->periodos = $periodos;
    }

    public function execute(CreateTipoCursoCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return TipoCursoValidation::invalid($violations);
        }

        $year = trim((string) $command->anyAnyaca);
        if ($year === '') {
            return Result::badRequest('app.panel.period_selector.required');
        }
        $command->anyAnyaca = $year;
        if ($this->periodos->findByAnyoAcademico($year) === null) {
            return Result::badRequest('backoffice.tipos_curso.messages.period_not_available');
        }
        if ($this->tiposCurso->findByTipoAndAnyo($command->tipoCodalf, $year) !== null) {
            return TipoCursoValidation::duplicate();
        }

        $tipoCurso = TipoCurso::create(
            null, $command->nomes, $command->nomen, $command->desces,
            $command->descen, $command->activo ? 'S' : 'N', $command->tipoCodalf, $command->anyAnyaca
        );
        try {
            $this->tiposCurso->insert($tipoCurso);
        } catch (DuplicateTipoCursoException $exception) {
            return TipoCursoValidation::duplicate();
        } catch (InvalidTipoCursoReferenceException $exception) {
            return Result::badRequest('backoffice.tipos_curso.messages.reference_invalid');
        }
        return Result::ok($tipoCurso);
    }
}
