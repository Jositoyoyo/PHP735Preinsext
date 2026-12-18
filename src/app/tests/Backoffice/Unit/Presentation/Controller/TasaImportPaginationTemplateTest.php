<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\ReadModel\Tasa\SearchTasasFromUxxiResultReadModel;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\TasaImportPage;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class TasaImportPaginationTemplateTest extends TestCase
{
    public function testRendersControlsAndNavigationForAnEmptyLaterPage(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/backoffice/Presentation/Views/pages/tasa/import');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function ($route, $params = []) { return '/' . $route . '?' . http_build_query($params); }));
        $twig->addFunction(new TwigFunction('csrf_token', static function () { return ''; }));
        $context = ['searched' => true, 'error' => null, 'anyoAcademico' => '2026-27', 'cursoCodigo' => '', 'pagination' => new TasaImportPage(2, 100, 'importe', 'DESC'), 'searchResult' => new SearchTasasFromUxxiResultReadModel([], 150)];
        $filter = $twig->render('_filter.html.twig', $context);
        self::assertStringContainsString('value="200"', $filter);
        self::assertStringContainsString('value="500"', $filter);
        $table = $twig->render('_table.html.twig', $context);
        self::assertStringContainsString('page=1', $table);
        self::assertStringContainsString('sort=importe', $table);
    }
}
