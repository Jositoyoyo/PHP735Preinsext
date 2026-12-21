<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\ReadModel\Curso\CursoListItemReadModel;
use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class CursoListTemplateTest extends TestCase
{
    public function testRendersSelectionsDescriptionsAndSortableDates(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/backoffice/Presentation/Views/pages/curso/list');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function () { return '/courses'; }));
        $twig->addFunction(new TwigFunction('isSuperUser', static function () { return false; }));
        $criteria = new CursoListCriteria('2026-27', ['semanas' => '0', 'mes' => '6', 'tipo_curso' => '48']);
        $filter = $twig->render('_filters.html.twig', ['criteria' => $criteria, 'weeks' => [0 => 'Undefined'], 'months' => [6 => 'June'], 'courseTypes' => [48 => 'Language']]);
        self::assertStringContainsString('value="0" selected', $filter);
        self::assertStringContainsString('value="6" selected', $filter);
        self::assertStringContainsString('value="48" selected', $filter);
        $default = $twig->render('_filters.html.twig', ['criteria' => new CursoListCriteria('2026-27'), 'weeks' => [], 'months' => [], 'courseTypes' => [48 => 'Language']]);
        self::assertStringContainsString('<option value="">backoffice.cursos.filters.all</option>', $default);
        self::assertStringNotContainsString('value="48" selected', $default);
        $item = new CursoListItemReadModel('1', 'A', 'Course', null, '0', '6', null, null, 'S', 'Sin definir', 'Not defined', 'Junio', 'June', '2026-06-15', '2026-06-30');
        $html = $twig->render('_table.html.twig', ['cursos' => [$item], 'app' => ['request' => ['locale' => 'en']]]);
        self::assertStringContainsString('Not defined', $html);
        self::assertStringContainsString('June', $html);
        self::assertStringContainsString('data-order="2026-06-15">15/06/2026', $html);
        self::assertStringContainsString('data-order="2026-06-30">30/06/2026', $html);
        self::assertStringNotContainsString('actions-column', $html);
        $empty = $twig->render('_table.html.twig', ['cursos' => [], 'app' => ['request' => ['locale' => 'en']]]);
        self::assertStringContainsString('colspan="8"', $empty);
        self::assertStringContainsString('backoffice.cursos.empty', $empty);
    }
}
