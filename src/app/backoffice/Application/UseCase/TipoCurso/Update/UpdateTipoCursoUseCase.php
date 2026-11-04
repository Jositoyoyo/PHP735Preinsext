<?php

namespace Backoffice\Application\UseCase\TipoCurso\Update;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UpdateTipoCursoUseCase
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

    public function execute(string $codnum, UpdateTipoCursoCommand $command): Result
    {
        $current = $this->tiposCurso->findOneByCodNum($codnum);
        if ($current === null) {
            return Result::badRequest('backoffice.tipos_curso.messages.not_found');
        }

        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $tipoCurso = TipoCurso::create(
            $codnum,
            $command->codalf,
            $command->nomes,
            $command->nomen,
            $command->desces,
            $command->descen,
            $command->activo ? 'S' : 'N',
            $command->tipoCodalf
        );

        $this->tiposCurso->update($tipoCurso);

        return Result::ok($tipoCurso);
    }
}
