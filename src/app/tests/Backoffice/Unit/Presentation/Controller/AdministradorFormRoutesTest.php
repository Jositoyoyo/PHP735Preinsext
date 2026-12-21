<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Presentation\Controller\Administrador\AdministradorCreateFormController;
use Backoffice\Presentation\Controller\Administrador\AdministradorEditFormController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;

class AdministradorFormRoutesTest extends TestCase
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
            ['GET', '/usuarios/crear', AdministradorCreateFormController::class, 'backoffice/usuarios/crear'],
            ['POST', '/usuarios/crear', AdministradorCreateFormController::class, 'backoffice/usuarios/crear'],
            ['GET', '/usuarios/12/editar', AdministradorEditFormController::class, 'backoffice/usuarios/editar'],
            ['POST', '/usuarios/12/editar', AdministradorEditFormController::class, 'backoffice/usuarios/editar'],
        ];
    }
}
