<?php

namespace Preinsext\Application\Service\Curso;

class CursosCucePorMesGrouper
{
    private const MESES_CUCE = 
    [
        6 => 'app.solicitud.curso.junio',
        7 => 'app.solicitud.curso.julio',
        8 => 'app.solicitud.curso.agosto',
        9 => 'app.solicitud.curso.septiembre',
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
