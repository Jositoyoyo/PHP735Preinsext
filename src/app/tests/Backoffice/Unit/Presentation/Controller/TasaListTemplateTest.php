<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use Backoffice\Application\ReadModel\Tasa\TasaListItemReadModel;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class TasaListTemplateTest extends TestCase
{
    public function testFiltersAndEmptyTableDoNotShowAcademicYear(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/backoffice/Presentation/Views/pages/tasa/list');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function () { return '/tasas'; }));
        $twig->addFunction(new TwigFunction('isSuperUser', static function () { return false; }));
        $twig->addFunction(new TwigFunction('csrf_token', static function () { return ''; }));
        $criteria = TasaListCriteria::fromArray(['importe_min' => '0', 'importe_max' => '20,50'], '2026-27');
        $form = $twig->render('_filters.html.twig', ['criteria' => $criteria]);
        self::assertStringNotContainsString('anyo_academico', $form);
        self::assertStringContainsString('name="importe_min" value="0"', $form);
        self::assertStringContainsString('name="importe_max" value="20,50"', $form);
        $table = $twig->render('_table.html.twig', ['tasas' => []]);
        self::assertStringNotContainsString('backoffice.tasas.table.year', $table);
        self::assertStringContainsString('colspan="5"', $table);
        $tasa = new TasaListItemReadModel('1', null, 'MNA', '2026-27', 'Tasa', 'Fee', '12.30', 'MANUAL', null);
        $row = $twig->render('_row.html.twig', ['tasa' => $tasa]);
        self::assertStringNotContainsString('2026-27', $row);
        self::assertStringContainsString('data-order="12.30"', $row);
    }
}
