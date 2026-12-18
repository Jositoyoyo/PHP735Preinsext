<?php

namespace Tests\Preinsext\Unit\Presentation\Controller;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class SolicitudCursoCefeTemplateTest extends TestCase
{
    public function testRendersCoursesAndEmptyMessage(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/preinsext/Presentation/Views/pages/solicitud/curso_cefe');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function ($route) { return '/' . $route; }));
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026-27', 'es');
        $solicitud->setTipoCodnum('2');
        $curso = CursoReadModel::create('C1', 'A123', 'Curso específico', null, null, '2026-27', '48', null, null, null, 2, null, null, 'semanas');
        $html = $twig->render('_formulario.html.twig', ['solicitud' => $solicitud, 'cursos' => [$curso]]);
        self::assertStringContainsString('Curso específico', $html);
        self::assertStringContainsString('data-value="C1"', $html);
        $solicitud->setCursoCodnum('C1');
        $selected = $twig->render('_formulario.html.twig', ['solicitud' => $solicitud, 'cursos' => [$curso]]);
        self::assertStringContainsString('app.action.seleccionado', $selected);
        $empty = $twig->render('_formulario.html.twig', ['solicitud' => $solicitud, 'cursos' => []]);
        self::assertStringContainsString('app.solicitud.curso_cefe.sin_cursos_disponibles', $empty);
        $wizard = (new SolicitudWizardService())->resolve($solicitud, 'curso');
        self::assertStringContainsString('preinsext.solicitud.tipo-curso', $twig->render('_botones.html.twig', ['wizard' => $wizard]));
    }
}
