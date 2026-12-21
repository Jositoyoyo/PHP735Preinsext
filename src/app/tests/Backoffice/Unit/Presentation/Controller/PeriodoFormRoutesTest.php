<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Presentation\Controller\Periodo\PeriodoCreateFormController;
use Backoffice\Presentation\Controller\Periodo\PeriodoEditFormController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;

class PeriodoFormRoutesTest extends TestCase
{
    /** @dataProvider routes */
    public function testFormRoute(string $method, string $url, string $controller, string $name): void
    {
        $routes = (static function () {
            return require dirname(__DIR__, 5) . '/backoffice/Presentation/Routes/routes.php';
        })();
        $context = new RequestContext();
        $context->setMethod($method);
        $match = (new UrlMatcher($routes, $context))->match($url);
        self::assertSame($controller, $match['_controller']);
        self::assertSame($name, $match['_route']);
    }

    public function routes(): array
    {
        return [
            ['GET', '/periodos/crear', PeriodoCreateFormController::class, 'backoffice/periodos/crear'],
            ['POST', '/periodos/crear', PeriodoCreateFormController::class, 'backoffice/periodos/crear'],
            ['GET', '/periodos/12/editar', PeriodoEditFormController::class, 'backoffice/periodos/editar'],
            ['POST', '/periodos/12/editar', PeriodoEditFormController::class, 'backoffice/periodos/editar'],
        ];
    }
}
