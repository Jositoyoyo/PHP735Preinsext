<?php

namespace Backoffice\Application\UseCase\TipoCurso\Create;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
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
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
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

        $this->tiposCurso->insert($tipoCurso);

        return Result::ok($tipoCurso);
    }
}
