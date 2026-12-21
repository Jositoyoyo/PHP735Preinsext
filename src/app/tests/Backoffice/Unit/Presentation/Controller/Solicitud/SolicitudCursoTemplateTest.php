<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Solicitud;

use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class SolicitudCursoTemplateTest extends TestCase
{
    public function testRendersDistinctCourseIdentifiersAndSelection(): void
    {
        $twig = $this->twig();
        $solicitud = $this->solicitud();
        $solicitud['cursoCodnum'] = '100';
        $solicitud['cursoCodalf'] = 'ABC';
        $courses = [
            (object) ['codnum' => '99', 'codalf' => 'ABC', 'nomes' => 'Curso', 'fechaInicio' => '01/01/27', 'fechaFin' => '05/01/27'],
            (object) ['codnum' => '100', 'codalf' => 'ABC', 'nomes' => 'Curso', 'fechaInicio' => '08/01/27', 'fechaFin' => '12/01/27'],
        ];
        $html = $twig->render('@backoffice/pages/solicitud/form/_curso.html.twig', ['solicitud' => $solicitud, 'availableCourses' => $courses]);
        self::assertStringContainsString('value="99"', $html);
        self::assertStringContainsString('value="100" selected', $html);
        self::assertStringContainsString('08/01/27 - 12/01/27', $html);
        self::assertStringContainsString('data-curso-codnum-url=', $html);
        self::assertStringContainsString('08/01/2027', $html);
        self::assertStringContainsString('12/01/2027', $html);
        self::assertStringContainsString('01/01/2027', $html);
    }

    public function testAssignedCourseDatesWithoutAlternativeDates(): void
    {
        $solicitud = $this->solicitud();
        $solicitud['cursoCodnum'] = '100';
        $solicitud['otraFechaInicio'] = null;
        $html = $this->twig()->render('@backoffice/pages/solicitud/form/_curso.html.twig', ['solicitud' => $solicitud, 'availableCourses' => []]);
        self::assertStringContainsString('08/01/2027', $html);
        self::assertStringContainsString('12/01/2027', $html);
    }

    public function testMissingCourseDatesShowPlaceholder(): void
    {
        $solicitud = $this->solicitud();
        $solicitud['cursoCodnum'] = '100';
        $solicitud['cursoFechaInicio'] = null;
        $solicitud['cursoFechaFin'] = null;
        $html = $this->twig()->render('@backoffice/pages/solicitud/form/_curso.html.twig', ['solicitud' => $solicitud, 'availableCourses' => []]);
        self::assertStringContainsString('app.solicitudes.form.readonly.curso.fecha_inicio', $html);
        self::assertStringContainsString('app.solicitudes.form.readonly.curso.fecha_fin', $html);
        self::assertGreaterThanOrEqual(2, substr_count($html, '>-</'));
    }

    public function testNoCoursesDisplaysMessageAndDisablesAssignment(): void
    {
        $html = $this->twig()->render('@backoffice/pages/solicitud/form/_curso.html.twig', ['solicitud' => $this->solicitud(), 'availableCourses' => []]);
        self::assertStringContainsString('app.solicitudes.form.messages.curso_no_options', $html);
        self::assertStringContainsString('data-curso-codnum-submit', $html);
        self::assertGreaterThanOrEqual(2, substr_count($html, 'disabled'));
    }

    private function solicitud(): array
    {
        return ['codnum' => '12', 'cursoCodnum' => null, 'cursoCodalf' => null,
            'anyoAcademico' => '2026-27', 'tipoCursoNombre' => 'Tipo', 'cursoNombreEs' => 'Curso',
            'cursoFechaInicio' => new \DateTimeImmutable('2027-01-08'), 'cursoFechaFin' => new \DateTimeImmutable('2027-01-12'),
            'otraFechaInicio' => new \DateTimeImmutable('2027-01-01'), 'otraFechaFin' => new \DateTimeImmutable('2027-01-05')];
    }

    private function twig(): Environment
    {
        $loader = new FilesystemLoader();
        $loader->addPath(dirname(__DIR__, 6) . '/backoffice/Presentation/Views', 'backoffice');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function () { return '/assign'; }));
        return $twig;
    }
}
