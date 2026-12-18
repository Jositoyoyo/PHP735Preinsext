<?php

namespace Backoffice\Application\UseCase\TipoCurso\Create;

class TipoCursoCodeGenerator
{
    public function generate(): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        for ($i = 0; $i < 10; $i++) {
            $code .= $alphabet[random_int(0, 35)];
        }
        return $code;
    }
}
