<?php

namespace Backoffice\Application\UseCase\TipoCurso\Update;

use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\TipoCurso\DuplicateTipoCursoException;
use Backoffice\Domain\Repository\TipoCurso\InvalidTipoCursoReferenceException;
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

        $year = trim((string) $current->getAnyAnyaca());
        if ($current->getAnyAnyaca() === '') {
            return Result::badRequest('app.panel.period_selector.required');
        }
        $existing = $this->tiposCurso->findByTipoAndAnyo($command->tipoCodalf, $year);
        if ($existing !== null && (string) $existing->getCodnum() !== $codnum) {
            return TipoCursoValidation::duplicate();
        }

        $tipoCurso = TipoCurso::create(
            $codnum,
            $command->nomes,
            $command->nomen,
            $command->desces,
            $command->descen,
            $command->activo ? 'S' : 'N',
            $command->tipoCodalf,
            $current->getAnyAnyaca()
        );

        try {
            $this->tiposCurso->update($tipoCurso);
        } catch (DuplicateTipoCursoException $exception) {
            return TipoCursoValidation::duplicate();
        } catch (InvalidTipoCursoReferenceException $exception) {
            return Result::badRequest('backoffice.tipos_curso.messages.reference_invalid');
        }

        return Result::ok($tipoCurso);
    }
}
