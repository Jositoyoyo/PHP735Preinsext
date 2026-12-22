<?php

namespace Tests\Preinsext\Unit\Presentation\Views;

use PHPUnit\Framework\TestCase;
use Preinsext\Infrastructure\Persistence\Mapper\SolicitudListReadModelMapper;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Symfony\Component\Translation\Translator;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class SolicitudesHomeViewTest extends TestCase
{
    /** @dataProvider courseDateCases */
    public function testCourseDates(string $locale, ?string $type, ?string $start, ?string $end, ?string $expected, ?string $otherStart = null, ?string $otherEnd = null): void
    {
        $root = dirname(__DIR__, 5) . '/preinsext/Presentation';
        $translator = new Translator($locale);
        $translator->addLoader('yaml', new YamlFileLoader());
        $translator->addResource('yaml', $root . '/Translations/messages.' . $locale . '.yaml', $locale);
        $twig = new Environment(new FilesystemLoader($root . '/Views/pages/home'), ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value, array $parameters = []) use ($translator) {
            return $translator->trans($value, $parameters);
        }));
        $twig->addFunction(new TwigFunction('isIndentificacion', static function () { return true; }));
        $twig->addFunction(new TwigFunction('path', static function () { return '/detalles'; }));

        $solicitud = SolicitudListReadModelMapper::mapRowToEntity((object) [
            'solicitud_codnum' => 1,
            'tipo_curso_codalf' => $type,
            'curso_fecha_inicio' => $start,
            'curso_fecha_fin' => $end,
            'solicitud_fecha_alta' => '2026-12-22',
            'otra_fecha_inicio' => $otherStart,
            'otra_fecha_fin' => $otherEnd,
        ]);
        $html = $twig->render('_solicitudes.html.twig', ['solicitudes' => [$solicitud]]);

        if ($expected === null) {
            if ($otherStart === null) {
                self::assertStringNotContainsString($translator->trans('app.solicitud.curso.fecha_inicio'), $html);
            } else {
                self::assertStringContainsString('Fecha inicio 25/12/2026 - Fecha fin 31/12/2026', $html);
                self::assertStringNotContainsString('11/07/2022', $html);
            }
        } else {
            self::assertStringContainsString($expected, $html);
            self::assertLessThan(strpos($html, $translator->trans('app.home.registrado_el')), strpos($html, $expected));
        }
        self::assertStringContainsString('22/12/2026', $html);
    }

    public function courseDateCases(): array
    {
        return [
            ['es', '52', '2022-07-11', '2022-07-15', 'Fecha inicio 11/07/2022 - Fecha fin 15/07/2022'],
            ['en', '52', '2022-07-11', null, 'Start date 11/07/2022 - End date -'],
            ['es', '52', null, '2022-07-15', 'Fecha inicio - - Fecha fin 15/07/2022'],
            ['es', '51', '2022-07-11', '2022-07-15', null],
            ['es', '51', '2022-07-11', '2022-07-15', null, '2026-12-25', '2026-12-31'],
            ['en', null, '2022-07-11', '2022-07-15', null],
        ];
    }
}
