<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Application\Service\Curso\CursosCucePorMesGrouper;

class CursosCucePorMesGrouperTest extends TestCase
{
    public function testGroupReturnsCuceMonthsWithTranslationKeys(): void
    {
        $grouped = (new CursosCucePorMesGrouper())->group([]);

        self::assertSame([6, 7, 8, 9], array_keys($grouped));
        self::assertSame('app.solicitud.curso.junio', $grouped[6]['translationKey']);
        self::assertSame('app.solicitud.curso.julio', $grouped[7]['translationKey']);
        self::assertSame('app.solicitud.curso.agosto', $grouped[8]['translationKey']);
        self::assertSame('app.solicitud.curso.septiembre', $grouped[9]['translationKey']);
        self::assertSame([], $grouped[6]['cursos']);
    }

    public function testGroupPlacesCoursesByMonthAndIgnoresNonCuceMonths(): void
    {
        $junio = $this->curso('1', 6);
        $julio = $this->curso('2', 7);
        $fueraCuce = $this->curso('3', 10);

        $grouped = (new CursosCucePorMesGrouper())->group([$julio, $fueraCuce, $junio]);

        self::assertSame([$junio], $grouped[6]['cursos']);
        self::assertSame([$julio], $grouped[7]['cursos']);
        self::assertSame([], $grouped[8]['cursos']);
        self::assertSame([], $grouped[9]['cursos']);
    }

    public function testGetMesesReturnsCuceMonths(): void
    {
        self::assertSame([6, 7, 8, 9], (new CursosCucePorMesGrouper())->getMeses());
    }

    private function curso(string $codnum, int $mes): CursoReadModel
    {
        return CursoReadModel::create(
            $codnum,
            'CUR' . $codnum,
            'Curso ' . $codnum,
            null,
            null,
            '2026',
            '51',
            null,
            null,
            null,
            null,
            $mes,
            2026,
            null
        );
    }
}
