<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Presentation\Controller\TipoCurso\TipoCreateFormController;
use Backoffice\Presentation\Controller\TipoCurso\TipoEditFormController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;

class TipoCursoFormRoutesTest extends TestCase
{
    /** @dataProvider routes */
    public function testRouteUsesExpectedController(string $url, string $method, string $expectedController, string $routeName): void
    {
        $routes = require dirname(__DIR__, 5) . '/backoffice/Presentation/Routes/routes.php';
        $context = new RequestContext();
        $context->setMethod($method);
        $match = (new UrlMatcher($routes, $context))->match($url);
        self::assertSame($expectedController, $match['_controller']);
        self::assertSame($routeName, $match['_route']);
    }

    public function routes(): array
    {
        return [
            ['/tipos-curso/crear', 'GET', TipoCreateFormController::class, 'backoffice/tipos_curso/crear'],
            ['/tipos-curso/crear', 'POST', TipoCreateFormController::class, 'backoffice/tipos_curso/crear'],
            ['/tipos-curso/2/editar', 'GET', TipoEditFormController::class, 'backoffice/tipos_curso/editar'],
            ['/tipos-curso/2/editar', 'POST', TipoEditFormController::class, 'backoffice/tipos_curso/editar'],
        ];
    }
}
