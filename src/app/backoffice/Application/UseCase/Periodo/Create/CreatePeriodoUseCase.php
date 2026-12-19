<?php

namespace Backoffice\Application\UseCase\Periodo\Create;

use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Domain\Repository\Periodo\DuplicatePeriodoException;
use Base\Shared\Application\Result\Result;
use Backoffice\Application\UseCase\Periodo\PeriodoValidation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Integration/Application/UseCase/Security/AdministradorLoginUseCaseIntegrationTest.php --do-not-cache-result
class CreatePeriodoUseCase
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

    public function execute(CreatePeriodoCommand $command): Result
    {
        $command->normalize();
        $violations = $this->validator->validate($command);

        if (count($violations) > 0) {
            return PeriodoValidation::invalid($violations);
        }

        if ($this->periodos->findByAnyoAcademico($command->anyoAcademico) !== null) {
            return Result::badRequest('backoffice.periodos.messages.anyo_exists');
        }

        $periodo = Periodo::create(
            $command->descripcion,
            $command->fechaDesde,
            $command->fechaHasta,
            $command->anyoAcademico,
            false
        );

        try {
            $this->periodos->create($periodo); // terminar de implementar el repositorio para persistir la entidad de dominios
        } catch (DuplicatePeriodoException $exception) {
            return Result::badRequest('backoffice.periodos.messages.anyo_exists');
        }

        return Result::ok($periodo);
    }
}
