<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Presentation\Controller\Curso\CursoFormController;
use Backoffice\Presentation\Controller\Curso\CursoUpdateController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;

class CursoEditRoutesTest extends TestCase
{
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
            ['GET', CursoFormController::class, 'backoffice/cursos/editar'],
            ['POST', CursoUpdateController::class, 'backoffice/cursos/actualizar'],
        ];
    }
}
