<?php

namespace Tests\Preinsext\Unit\Presentation\Views;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\ReadModel\SolicitudReadModel;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;

class SolicitudResguardoPdfViewTest extends TestCase
{
    public function testRendersSolicitudDetailWithIsolatedPartials(): void
    {
        $solicitudDetail = $this->createMock(SolicitudReadModel::class);
        $solicitudDetail->method('getReferencia')->willReturn('PRE-2026-001');
        $solicitudDetail->method('getNombreCompleto')->willReturn('Ada Lovelace');
        $solicitudDetail->method('getDocumento')->willReturn('Pasaporte P-123');
        $solicitudDetail->method('getCursoNombre')->willReturn('Curso intensivo');
        $solicitudDetail->method('getTipoCursoNombre')->willReturn('Español general');
        $solicitudDetail->method('getMetodoPago')->willReturn('Tarjeta');
        $solicitudDetail->method('tieneAlojamiento')->willReturn(false);

        $loader = new FilesystemLoader();
        $loader->addPath(
            dirname(__DIR__, 5) . '/preinsext/Presentation/Views',
            'preinsext'
        );

        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function (string $message, array $parameters = []): string {
            return strtr($message, $parameters);
        }));

        $html = $twig->render(
            '@preinsext/pages/solicitud/resguardo/pdf/index.html.twig',
            ['SolicitudReadModel' => $solicitudDetail]
        );

        self::assertStringContainsString('PRE-2026-001', $html);
        self::assertStringContainsString('Ada Lovelace', $html);
        self::assertStringContainsString('Pasaporte P-123', $html);
        self::assertStringContainsString('Curso intensivo', $html);
        self::assertStringContainsString('Español general', $html);
        self::assertStringContainsString('Tarjeta', $html);
        self::assertStringContainsString('app.resguardo.pdf.no_alojamiento', $html);
    }
}
