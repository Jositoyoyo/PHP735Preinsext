<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\Abstractions\Persistence\Curso\CursoListRepositoryInterface;
use Backoffice\Application\UseCase\Curso\Listing\ListCursosUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Presentation\Controller\Curso\CursoListController;
use Backoffice\Presentation\Session\AdminSessionData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class CursoListControllerTest extends TestCase
{
    /** @dataProvider locales */
    public function testListsTypesForSelectedYearIncludingInactive(string $locale, string $expected): void
    {
        $list = $this->createMock(CursoListRepositoryInterface::class);
        $list->method('findByCriteria')->willReturn([]);
        $catalog = $this->createMock(UimpRepositoryInterface::class);
        $catalog->method('findAllMeses')->willReturn([]);
        $catalog->method('findAllSemanasIncludingInactive')->willReturn([]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findAll')->willReturn([
            TipoCurso::create('1', 'Español', 'Spanish', null, null, 'N', '48', '2026-27'),
            TipoCurso::create('2', 'Otro', 'Other', null, null, 'S', '51', '2025-26'),
            TipoCurso::create('3', '', '', null, null, 'S', '52', '2026-27'),
        ]);
        $controller = new class(new ListCursosUseCase($list), $catalog, $types) extends CursoListController {
            public $renderData;
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $request = Request::create('/cursos', 'GET', ['tipo_curso' => '48']);
        $request->setLocale($locale);
        $controller($request);
        self::assertSame([48 => $expected, 52 => '52'], $controller->renderData['courseTypes']);
        self::assertSame('48', $controller->renderData['criteria']->get('tipo_curso'));
    }

    public function locales(): array { return [['es', 'Español'], ['en', 'Spanish']]; }
}
