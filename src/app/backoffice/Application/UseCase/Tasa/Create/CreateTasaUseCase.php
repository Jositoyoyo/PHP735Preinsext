<?php

namespace Backoffice\Application\UseCase\Tasa\Create;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Backoffice\Domain\Exception\InvalidTasaException;

class CreateTasaUseCase
{

    /** @var TasaRepositoryInterface */ 
    private $tasas;
    /** @var ValidatorInterface */
    private $validator;

    public function __construct(TasaRepositoryInterface $tasas, ValidatorInterface $validator)
    {
        $this->tasas = $tasas;
        $this->validator = $validator;
    }

    public function execute(CreateTasaCommand $command): Result
    {
        $command->cursoCodigo = 'MNA';
        $command->ambitoPresupuesto = 'GENERAL';
        $command->normalize();

        $violations = $this->validator->validate($command);
        if (count($violations) > 0) 
        {
            return Result::badRequest('backoffice.datos_no_validos', ValidationErrorFormatter::toArray($violations));
        }

        try {
            $tasa = Tasa::manual(
                $command->cursoCodigo,
                $command->anyoAcademico,
                $command->descripcion,
                $command->importe,
                $command->descripcionIngles,
                null,
                $command->conceptoPresupuesto,
                $command->ambitoPresupuesto
            );
        } catch (InvalidTasaException $exception) {
            return Result::badRequest($exception->getMessage());
        }


        $this->tasas->save($tasa);
        return Result::created($tasa, 'backoffice.tasas.messages.created');
    }
}
