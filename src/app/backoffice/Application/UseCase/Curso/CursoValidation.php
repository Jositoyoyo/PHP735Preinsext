<?php

namespace Backoffice\Application\UseCase\Curso;

use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidationErrorFormatter;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class CursoValidation
{
    public static function invalidType(): Result
    {
        $message = 'backoffice.cursos.messages.invalid_type_year';
        return Result::badRequest($message, null, ['errors' => ['tipo_codnum' => $message]]);
    }

    public static function invalidWeeks(): Result
    {
        $message = 'backoffice.cursos.messages.invalid_weeks';
        return Result::badRequest($message, null, ['errors' => ['num_semanas' => $message]]);
    }

    public static function error(): Result
    {
        $message = 'backoffice.cursos.messages.error';
        return Result::error($message);
    }

    public static function invalid(ConstraintViolationListInterface $violations): Result
    {
        $aliases = ['anyAnyaca' => 'any_anyaca', 'tipoCodnum' => 'tipo_codnum', 'fechaInicio' => 'fecha_inicio', 'fechaFin' => 'fecha_fin', 'numSemanas' => 'num_semanas'];
        $errors = [];
        foreach ($violations as $violation) {
            $path = $violation->getPropertyPath();
            $field = $aliases[$path] ?? $path;
            if (!isset($errors[$field])) {
                $errors[$field] = $violation->getMessage();
            }
        }
        return Result::badRequest(ValidationErrorFormatter::toString($violations), null, ['errors' => $errors]);
    }
}
