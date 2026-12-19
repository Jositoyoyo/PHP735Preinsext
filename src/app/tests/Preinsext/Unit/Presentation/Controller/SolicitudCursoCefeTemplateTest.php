<?php

namespace Tests\Preinsext\Unit\Presentation\Controller;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Presentation\TwigExtensions\PreinsextTwigExtension;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Symfony\Component\Translation\Translator;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class SolicitudCursoCefeTemplateTest extends TestCase
{
    public function testCourseTypeFormShowsEmptyMessage(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/preinsext/Presentation/Views/pages/solicitud/tipo_curso');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function ($route) { return '/' . $route; }));
        $twig->addFunction(new TwigFunction('cardColumnClass', static function () { return 'col'; }));
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026-27', 'es');
        $html = $twig->render('_formulario.html.twig', ['solicitud' => $solicitud, 'tiposCursos' => []]);
        self::assertStringContainsString('app.solicitud.tipo_curso.sin_tipos_disponibles', $html);
    }

    public function testRendersCoursesAndEmptyMessage(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/preinsext/Presentation/Views/pages/solicitud/curso_cefe');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $extension = new PreinsextTwigExtension(new RequestStack(), $this->createMock(SessionInterface::class), $this->wizard(), $this->createMock(IPeriodoAcademicoAvailabilityService::class));
        $twig->addExtension($extension);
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
        $wizard = ($this->wizard())->resolve($solicitud, 'curso');
        self::assertStringContainsString('preinsext.solicitud.tipo-curso', $twig->render('_botones.html.twig', ['wizard' => $wizard]));
    }

    /** @dataProvider dateRanges */
    public function testRendersLocalizedDates(string $locale, ?string $start, ?string $end, string $expected): void
    {
        $base = dirname(__DIR__, 5) . '/preinsext/Presentation';
        $twig = new Environment(new FilesystemLoader($base . '/Views/pages/solicitud/curso_cefe'), ['strict_variables' => true]);
        $translator = new Translator($locale);
        $translator->addLoader('yaml', new YamlFileLoader());
        $translator->addResource('yaml', $base . '/Translations/messages.' . $locale . '.yaml', $locale);
        $twig->addFilter(new TwigFilter('trans', [$translator, 'trans']));
        $twig->addFunction(new TwigFunction('path', static function ($route) { return '/' . $route; }));
        $extension = new PreinsextTwigExtension(new RequestStack(), $this->createMock(SessionInterface::class), $this->wizard(), $this->createMock(IPeriodoAcademicoAvailabilityService::class));
        $twig->addExtension($extension);
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026-27', 'es');
        $curso = CursoReadModel::create('C1', 'A123', 'Curso', null, null, '2026-27', '48', $start, $end, null, 2, null, null, 'TWO-WEEK');
        $html = $twig->render('_formulario.html.twig', ['solicitud' => $solicitud, 'cursos' => [$curso]]);
        self::assertStringContainsString($expected, $html);
        self::assertStringNotContainsString('TWO-WEEK', $html);
    }

    public function dateRanges(): array
    {
        return [
            ['es', '06/07/26', '10/07/26', 'Del 6 al 10 de julio de 2026'],
            ['en', '2026-07-06', '2026-07-10', 'From July 6 to 10, 2026'],
            ['es', '30/06/2026', '10/07/2026', 'Del 30 de junio al 10 de julio de 2026'],
            ['en', '2026-06-30', '2026-07-10', 'From June 30 to July 10, 2026'],
            ['es', '2026-12-30', '2027-01-10', 'Del 30 de diciembre de 2026 al 10 de enero de 2027'],
            ['en', '2026-12-30', '2027-01-10', 'From December 30, 2026 to January 10, 2027'],
            ['es', null, '2026-07-10', 'Fechas no disponibles'],
            ['en', '2026-02-31', '2026-07-10', 'Dates unavailable'],
            ['es', '2026-07-10', '2026-07-06', 'Fechas no disponibles'],
        ];
    }

    public function testWeeksOnlyAppearForCuceCourses(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/preinsext/Presentation/Views/pages/solicitud/detalles');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function ($route) { return '/' . $route; }));
        $solicitud = ['tipoCursoNombre' => 'Curso', 'otraFecha' => 'N', 'cursoCodalf' => 'A', 'cursoNombre' => 'Nombre', 'anyoAcademico' => '2026-27', 'cursoFechaInicio' => null, 'cursoFechaFin' => null, 'cursoNumHoras' => '20', 'cursoNumSemanas' => '2', 'cursoTipoCodalf' => '48'];
        self::assertStringNotContainsString('app.resguardo.pdf.semana', $twig->render('_curso.html.twig', ['solicitud' => $solicitud]));
        $solicitud['cursoTipoCodalf'] = '51';
        self::assertStringContainsString('app.resguardo.pdf.semana', $twig->render('_curso.html.twig', ['solicitud' => $solicitud]));
    }

    private function wizard(): SolicitudWizardService
    {
        $types = $this->createMock(\Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->willReturnCallback(static function ($id) {
            if ($id === '1') { return \Preinsext\Application\ReadModel\TipoCursoReadModel::create('1', 'CUCE', null, 'S', '51', '2026'); }
            if ($id === '2' || $id === '3') { return \Preinsext\Application\ReadModel\TipoCursoReadModel::create($id, 'Tipo', null, 'S', '48', '2026'); }
            return null;
        });
        return new SolicitudWizardService($types);
    }
}
