<?php

namespace Backoffice\Application\UseCase\Periodo;

use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class PeriodoValidation
{
    public static function invalid(ConstraintViolationListInterface $violations): Result
    {
        $fields = [
            'descripcion' => 'descripcion',
            'anyoAcademico' => 'anyo_academico',
            'fechaDesde' => 'fecha_desde',
            'fechaHasta' => 'fecha_hasta',
        ];
        $errors = [];
        foreach ($violations as $violation) {
            $path = $violation->getPropertyPath();
            if (isset($fields[$path]) && !isset($errors[$fields[$path]])) {
                $errors[$fields[$path]] = $violation->getMessage();
            }
        }
        return Result::badRequest(ValidationErrorFormatter::toString($violations), null, ['errors' => $errors]);
    }
}
