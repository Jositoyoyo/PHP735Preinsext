<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Presentation\Controller\Curso\CursoEditFormController;
use Backoffice\Presentation\Controller\Curso\CursoCreateFormController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;

class CursoEditRoutesTest extends TestCase
{
    /** @dataProvider createMethods */
    public function testCreateRouteUsesCreateController(string $method): void
    {
        $routes = require dirname(__DIR__, 5) . '/backoffice/Presentation/Routes/routes.php';
        $context = new RequestContext();
        $context->setMethod($method);
        $match = (new UrlMatcher($routes, $context))->match('/cursos/crear');
        self::assertSame(CursoCreateFormController::class, $match['_controller']);
        self::assertSame('backoffice/cursos/crear', $match['_route']);
    }

    public function createMethods(): array
    {
        return [['GET'], ['POST']];
    }

    /** @dataProvider routes */
    public function testSameUrlUsesControllerForHttpMethod(string $method, string $expectedController, string $name): void
    {
        $routes = require dirname(__DIR__, 5) . '/backoffice/Presentation/Routes/routes.php';
        $context = new RequestContext();
        $context->setMethod($method);
        $match = (new UrlMatcher($routes, $context))->match('/cursos/4/editar');
        self::assertSame($expectedController, $match['_controller']);
        self::assertSame($name, $match['_route']);
        self::assertSame('4', $match['codnum']);
    }

    public function routes(): array
    {
        return [
            ['GET', CursoEditFormController::class, 'backoffice/cursos/editar'],
            ['POST', CursoEditFormController::class, 'backoffice/cursos/actualizar'],
        ];
    }
}
