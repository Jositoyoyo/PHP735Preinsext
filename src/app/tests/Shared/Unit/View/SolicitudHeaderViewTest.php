<?php

namespace Tests\Shared\Unit\View;

use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class SolicitudHeaderViewTest extends TestCase
{
    public function testRendersEveryActionForSuperUserAndEligibleSolicitud(): void
    {
        $rendered = $this->renderHeader('A', true);

        self::assertStringContainsString('id="solicitudActionsMenu"', $rendered);
        self::assertStringNotContainsString('id="adminMenu"', $rendered);
        self::assertStringContainsString('/backoffice/presupuestos/solicitud', $rendered);
        self::assertStringContainsString('id="btnOpenLog"', $rendered);
        self::assertStringContainsString('/backoffice/solicitudes/pdf', $rendered);
        self::assertStringContainsString('/backoffice/solicitudes/eliminar', $rendered);
        self::assertStringContainsString('type="submit" class="dropdown-item text-danger"', $rendered);
        self::assertStringContainsString('/backoffice/solicitudes', $rendered);
    }

    public function testHidesRestrictedActionsButKeepsHistoryAndPdf(): void
    {
        $rendered = $this->renderHeader('P', false);

        self::assertStringNotContainsString('/backoffice/presupuestos/solicitud', $rendered);
        self::assertStringNotContainsString('/backoffice/solicitudes/eliminar', $rendered);
        self::assertStringContainsString('id="btnOpenLog"', $rendered);
        self::assertStringContainsString('/backoffice/solicitudes/historial', $rendered);
        self::assertStringContainsString('/backoffice/solicitudes/pdf', $rendered);
    }

    private function renderHeader(string $status, bool $superUser): string
    {
        $root = dirname(__DIR__, 5);
        $template = (string) file_get_contents(
            $root . '/app/backoffice/Presentation/Views/pages/solicitud/form/_header.html.twig'
        );
        $twig = new Environment(new ArrayLoader(['header' => $template]), ['autoescape' => 'html']);
        $twig->addFilter(new TwigFilter('trans', static function ($value) {
            return $value;
        }));
        $twig->addFunction(new TwigFunction('path', static function ($route) {
            return '/' . $route;
        }));
        $twig->addFunction(new TwigFunction('csrf_token', static function () {
            return '<input type="hidden" name="csrf" value="token">';
        }, ['is_safe' => ['html']]));
        $twig->addFunction(new TwigFunction('sessionData', static function () use ($superUser) {
            return new class($superUser) {
                /** @var bool */
                private $superUser;

                public function __construct(bool $superUser)
                {
                    $this->superUser = $superUser;
                }

                public function isSuperUser(): bool
                {
                    return $this->superUser;
                }
            };
        }));

        return $twig->render('header', [
            'solicitud' => [
                'codnum' => '10',
                'estadoPreferenciaId' => $status,
            ],
        ]);
    }
}
