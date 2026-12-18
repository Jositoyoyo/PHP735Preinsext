<?php

namespace Backoffice\Application\UseCase\Periodo\Update;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UpdatePeriodoUseCase
{
    /** @var PeriodoRepositoryInterface */
    private $periodos;

    /** @var ValidatorInterface */
    private $validator;

    public function __construct(PeriodoRepositoryInterface $periodos, ValidatorInterface $validator)
    {
        $this->periodos = $periodos;
        $this->validator = $validator;
    }

    public function execute(string $codnum, UpdatePeriodoCommand $command): Result
    {
        $current = $this->periodos->findById($codnum);
        if ($current === null) {
            return Result::badRequest('backoffice.periodos.messages.not_found');
        }

        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return Result::badRequest(ValidationErrorFormatter::toString($violations));
        }

        $existing = $this->periodos->findByAnyoAcademico($command->anyoAcademico);
        if ($existing !== null && $existing->getCodnum() !== $codnum) {
            return Result::badRequest('backoffice.periodos.messages.anyo_exists');
        }

        try {
            $this->periodos->update(
                $codnum,
                $command->descripcion,
                $command->fechaDesde,
                $command->fechaHasta,
                $command->anyoAcademico
            );
        } catch (DuplicatePeriodoException $exception) {
            return Result::badRequest('backoffice.periodos.messages.anyo_exists');
        }

        return Result::ok($this->periodos->findById($codnum));
    }
}
