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

        if ($this->tiposCurso->findOneByTipoCodalf($command->tipoCodalf) !== null) {
            return TipoCursoValidation::duplicate('tipo_codalf');
        }
        if ($this->tiposCurso->findOneByCodalf($command->codalf) !== null) {
            return TipoCursoValidation::duplicate('codalf');
        }

        $tipoCurso = TipoCurso::create(
            null,
            $command->codalf,
            $command->nomes,
            $command->nomen,
            $command->desces,
            $command->descen,
            $command->activo ? 'S' : 'N',
            $command->tipoCodalf
        );

        try {
            $this->tiposCurso->insert($tipoCurso);
        } catch (DuplicateTipoCursoException $exception) {
            return TipoCursoValidation::duplicate($exception->getField());
        }

        return Result::ok($tipoCurso);
    }
}
