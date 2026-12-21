<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\Abstractions\Persistence\Curso\CursoListRepositoryInterface;
use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Application\UseCase\Curso\Listing\ListCursosUseCase;
use Backoffice\Presentation\Controller\Curso\CursoListController;
use Backoffice\Presentation\Form\Curso\CursoListFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class CursoListControllerTest extends TestCase
{
    public function testUsesSessionYearAndPassesCriteriaToForm(): void
    {
        $list = $this->createMock(CursoListRepositoryInterface::class);
        $list->expects(self::once())->method('findByCriteria')->with(self::callback(static function (CursoListCriteria $criteria): bool {
            return $criteria->getAnyoAcademico() === '2026-27' && $criteria->getTipoCurso() === '1';
        }))->willReturn([]);
        $form = $this->createMock(FormInterface::class);
        $form->method('createView')->willReturn(new FormView());
        $filterType = $this->createMock(CursoListFormType::class);
        $filterType->expects(self::once())->method('createForm')->with(self::isInstanceOf(CursoListCriteria::class));
        $filterType->method('getForm')->willReturn($form);
        $controller = new class(new ListCursosUseCase($list), $filterType) extends CursoListController {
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
        $controller(Request::create('/cursos', 'GET', ['tipo_curso' => '1', 'any_anyaca' => '2025-26']));
        self::assertInstanceOf(FormView::class, $controller->renderData['filterForm']);
        self::assertSame([], $controller->renderData['viewData']->getItems());
    }
}
