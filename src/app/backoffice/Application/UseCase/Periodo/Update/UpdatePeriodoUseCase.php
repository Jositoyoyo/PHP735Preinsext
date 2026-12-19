<?php

namespace Backoffice\Application\UseCase\Periodo\Update;

use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Backoffice\Domain\Repository\Periodo\PeriodoTieneTiposCursoException;
use Base\Shared\Application\Result\Result;
use Backoffice\Application\UseCase\Periodo\PeriodoValidation;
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
            return PeriodoValidation::invalid($violations);
        }

        $changed = $command->anyoAcademico !== $current->getAnyoAcademico();
        $hasTypes = $changed && $this->periodos->hasTiposCurso($current->getAnyoAcademico());
        try {
            $updated = $current->actualizar($command->descripcion, $command->fechaDesde, $command->fechaHasta, $command->anyoAcademico, $hasTypes);
        } catch (PeriodoTieneTiposCursoException $exception) {
            return $this->yearHasTypes();
        }
        if ($changed) {
            $existing = $this->periodos->findByAnyoAcademico($command->anyoAcademico);
            if ($existing !== null && (string) $existing->getCodnum() !== $codnum) {
                return Result::badRequest('backoffice.periodos.messages.anyo_exists');
            }
        }

        try {
            $updated = $this->periodos->update($updated);
        } catch (DuplicatePeriodoException $exception) {
            return Result::badRequest('backoffice.periodos.messages.anyo_exists');
        } catch (PeriodoTieneTiposCursoException $exception) {
            return $this->yearHasTypes();
        }

        return Result::ok($updated);
    }

    public function canChangeYear(string $year): bool
    {
        return !$this->periodos->hasTiposCurso($year);
    }

    private function yearHasTypes(): Result
    {
        $message = 'backoffice.periodos.messages.anyo_has_types';
        return Result::badRequest($message, null, ['errors' => ['anyo_academico' => $message]]);
    }
}
