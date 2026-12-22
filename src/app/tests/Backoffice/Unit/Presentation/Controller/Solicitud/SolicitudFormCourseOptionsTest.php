<?php

namespace Tests\Backoffice\Unit\Presentation\Controller\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailViewDataReadModel;
use Backoffice\Application\UseCase\Solicitud\AssignCurso\AssignSolicitudCursoUseCase;
use Backoffice\Application\UseCase\Solicitud\Get\GetSolicitudGetUseCase;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudDetailMapper;
use Backoffice\Presentation\Controller\Solicitud\SolicitudFormController;
use Backoffice\Presentation\Form\Solicitud\SolicitudFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class SolicitudFormCourseOptionsTest extends TestCase
{
    public function testLoadsCourseOptionsFromApplicationYearAndType(): void
    {
        $solicitud = SolicitudDetailMapper::mapRowToEntity((object) [
            'codnum' => '12', 'any_anyaca' => '2026-27', 'tipo_codnum' => '7',
            'otra_fecha_inicio' => new \DateTimeImmutable('2026-07-13'),
            'otra_fecha_fin' => new \DateTimeImmutable('2026-08-07'),
        ]);
        $get = $this->createMock(GetSolicitudGetUseCase::class);
        $get->method('execute')->with('12')->willReturn(Result::ok(new SolicitudDetailViewDataReadModel($solicitud)));
        $form = $this->createMock(FormInterface::class);
        $form->method('createView')->willReturn(new FormView());
        $type = $this->createMock(SolicitudFormType::class);
        $type->method('getForm')->willReturn($form);
        $assign = $this->createMock(AssignSolicitudCursoUseCase::class);
        $assign->expects(self::once())->method('availableCourses')->with('2026-27', '7')->willReturn([]);
        $controller = new class($get, $type, $assign) extends SolicitudFormController {
            public $viewData;
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->viewData = $data;
                return new Response('', $status, $headers);
            }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSelectedPeriodoAnyoAcademico('2025-26');
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $controller(new Request([], [], ['codnum' => '12']));
        self::assertSame([], $controller->viewData['availableCourses']);
    }
}
