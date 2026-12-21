<?php

namespace Backoffice\Presentation\Form\Curso;

use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;

class CursoFormData
{
    public static function fromCurso(CursoDetailReadModel $curso): array
    {
        return [
            'codalf' => $curso->getCodalf(),
            'nomes' => $curso->getNomes(),
            'nomen' => $curso->getNomen(),
            'desces' => $curso->getDesces(),
            'descen' => $curso->getDescen(),
            'centro' => $curso->getCentro(),
            'any_anyaca' => $curso->getAnyAnyaca(),
            'tipo_codnum' => $curso->getTipoCursoCodnum(),
            'fecha_inicio' => $curso->getFechaInicio(),
            'fecha_fin' => $curso->getFechaFin(),
            'numhor' => $curso->getNumhor(),
            'num_semanas' => $curso->getNumSemanas() !== null ? (string) $curso->getNumSemanas() : null,
            'mes' => $curso->getMes() !== null ? (string) $curso->getMes() : null,
            'anio' => $curso->getAnio(),
        ];
    }
}
