<?php

namespace Preinsext\Application\Service\Curso;

class CursosCucePorMesGrouper
{
    private const MESES_CUCE = 
    [
        1 => 'app.solicitud.curso.enero',
        2 => 'app.solicitud.curso.febrero',
        3 => 'app.solicitud.curso.marzo',
        4 => 'app.solicitud.curso.abril',
        5 => 'app.solicitud.curso.mayo',
        6 => 'app.solicitud.curso.junio',
        7 => 'app.solicitud.curso.julio',
        8 => 'app.solicitud.curso.agosto',
        9 => 'app.solicitud.curso.septiembre',
        10 => 'app.solicitud.curso.octubre',
        11 => 'app.solicitud.curso.noviembre',
        12 => 'app.solicitud.curso.diciembre',
    ];

    public function group(array $cursos): array
    {
        $cursosPorMes = [];
        foreach (self::MESES_CUCE as $mes => $translationKey) {
            $cursosPorMes[$mes] = [
                'translationKey' => $translationKey,
                'cursos' => [],
            ];
        }

        foreach ($cursos as $curso) 
        {
            $mes = $curso->getMes();
            if (isset($cursosPorMes[$mes])) {
                $cursosPorMes[$mes]['cursos'][] = $curso;
            }
        }

        return $cursosPorMes;
    }

    public function getMeses(): array
    {
        return array_keys(self::MESES_CUCE);
    }
}
