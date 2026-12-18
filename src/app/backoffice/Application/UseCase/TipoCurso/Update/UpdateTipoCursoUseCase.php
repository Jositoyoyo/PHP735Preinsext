<?php

namespace Backoffice\Application\UseCase\TipoCurso\Update;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Application\UseCase\TipoCurso\TipoCursoValidation;
use Base\Shared\Application\Result\Result;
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
            return TipoCursoValidation::invalid($violations);
        }

        $sameType = $this->tiposCurso->findOneByTipoCodalf($command->tipoCodalf);
        if ($sameType !== null && $sameType->getCodnum() !== $codnum) {
            return TipoCursoValidation::duplicate('tipo_codalf');
        }
        $sameCode = $this->tiposCurso->findOneByCodalf($command->codalf);
        if ($sameCode !== null && $sameCode->getCodnum() !== $codnum) {
            return TipoCursoValidation::duplicate('codalf');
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

        try {
            $this->tiposCurso->update($tipoCurso);
        } catch (DuplicateTipoCursoException $exception) {
            return TipoCursoValidation::duplicate($exception->getField());
        }

        return Result::ok($tipoCurso);
    }
}
