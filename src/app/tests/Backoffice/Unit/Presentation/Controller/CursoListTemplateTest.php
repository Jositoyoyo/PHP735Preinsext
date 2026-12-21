<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\ReadModel\Curso\CursoListItemReadModel;
use Backoffice\Presentation\Form\Curso\CursoListFormFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Form\TwigRendererEngine;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\Form\Forms;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;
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

    public function testRendersSymfonyGetFormWithSelectedChoices(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/backoffice/Presentation/Views/pages/curso/list');
        $loader->addPath(dirname((new \ReflectionClass(FormExtension::class))->getFileName()) . '/../Resources/views/Form');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function () { return '/courses'; }));
        $twig->addExtension(new FormExtension());
        $engine = new TwigRendererEngine(['form_div_layout.html.twig'], $twig);
        $twig->addRuntimeLoader(new FactoryRuntimeLoader([FormRenderer::class => static function () use ($engine) { return new FormRenderer($engine); }]));
        $factory = Forms::createFormFactoryBuilder()->addExtension(new CsrfExtension(new CsrfTokenManager()))->addType(new CursoListFormFactory())->getFormFactory();
        $form = $factory->create(CursoListFormFactory::class, ['tipo_curso' => '48', 'semanas' => '0', 'mes' => '6'], ['tipos' => [48 => 'Language'], 'semanas' => [0 => 'Undefined'], 'meses' => [6 => 'June']]);
        $html = $twig->render('_filters.html.twig', ['form' => $form->createView()]);
        self::assertStringContainsString('method="get"', $html);
        self::assertStringContainsString('name="tipo_curso"', $html);
        self::assertStringContainsString('value="0" selected="selected"', $html);
        self::assertStringContainsString('value="6" selected="selected"', $html);
        self::assertStringContainsString('value="48" selected="selected"', $html);
        self::assertStringContainsString('href="/courses"', $html);
    }
}
