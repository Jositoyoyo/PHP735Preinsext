<?php

namespace Backoffice\Application\UseCase\TipoCurso;

use Base\Shared\Application\Result\Result;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class TipoCursoValidation
{
    public static function duplicate(): Result
    {
        $message = 'backoffice.tipos_curso.messages.tipo_exists';
        return Result::badRequest($message, null, ['errors' => ['tipo_codalf' => $message]]);
    }

    public static function invalid(ConstraintViolationListInterface $violations): Result
    {
        $errors = [];
        foreach ($violations as $violation) {
            $field = $violation->getPropertyPath() === 'tipoCodalf' ? 'tipo_codalf' : $violation->getPropertyPath();
            if (!isset($errors[$field])) {
                $errors[$field] = $violation->getMessage();
            }
        }
        return Result::badRequest(reset($errors) ?: '', null, ['errors' => $errors]);
    }

}
