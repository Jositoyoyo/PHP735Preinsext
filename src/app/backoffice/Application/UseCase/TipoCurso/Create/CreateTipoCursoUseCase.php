<?php

namespace Backoffice\Application\UseCase\TipoCurso\Create;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Application\UseCase\TipoCurso\TipoCursoValidation;
use Base\Shared\Application\Result\Result;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CreateTipoCursoUseCase
{
    /** @var TipoCursoRepositoryInterface */
    private $tiposCurso;

    /** @var ValidatorInterface */
    private $validator;
    public function __construct(TipoCursoRepositoryInterface $tiposCurso, ValidatorInterface $validator)
    {
        $this->tiposCurso = $tiposCurso;
        $this->validator = $validator;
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
        }
        return Result::ok($tipoCurso);
    }
}
