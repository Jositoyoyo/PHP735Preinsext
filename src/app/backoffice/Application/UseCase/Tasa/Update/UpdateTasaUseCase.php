<?php

namespace Backoffice\Application\UseCase\Tasa\Update;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Backoffice\Domain\Entity\Tasa\TasaOrigin;
use Backoffice\Domain\Exception\InvalidTasaException;

class UpdateTasaUseCase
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

    public function execute(string $id, UpdateTasaCommand $command): Result
    {
        if (!$tasa = $this->tasas->findById($id)) 
        {
            return Result::notFound('backoffice.tasas.messages.not_found');
        }

        $command->anyoAcademico = $tasa->getAnyoAcademico();
        $command->cursoCodigo = $tasa->getCursoCodigo();
        $command->ambitoPresupuesto = 'GENERAL';
        $command->normalize();
        $violations = $this->validator->validate($command);
        if (count($violations) > 0) 
        {
            return Result::badRequest('backoffice.datos_no_validos', ValidationErrorFormatter::toArray($violations));
        }
        
        try {
            if ($tasa->getOrigen() === TasaOrigin::MANUAL) {
                $tasa->updateManual(
                    $command->cursoCodigo,
                    $command->anyoAcademico,
                    $command->descripcion,
                    $command->importe,
                    $command->descripcionIngles
                );
            } else {
                $tasa->updateImportedEditableFields(
                    $command->descripcion,
                    $command->importe,
                    $command->descripcionIngles
                );
            }
            $tasa->classifyForBudget(
                $command->conceptoPresupuesto,
                $command->ambitoPresupuesto
            );
        } catch (InvalidTasaException $exception) {
            return Result::badRequest($exception->getMessage());
        }

        $this->tasas->save($tasa);
        return Result::ok($tasa, 'backoffice.tasas.messages.saved');

    }
}
