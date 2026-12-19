<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Curso\Create\CreateCursoCommand;
use Backoffice\Application\UseCase\Curso\Create\CreateCursoUseCase;
use Backoffice\Application\UseCase\Curso\Get\GetCursoUseCase;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoUseCase;
use Backoffice\Presentation\Controller\Curso\CursoFormController;
use Backoffice\Presentation\Form\Curso\CursoFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Backoffice\Application\Service\Plan\PlanPeriodoFormatter;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class CursoFormControllerTest extends TestCase
{
    /** @dataProvider courseTypes */
    public function testEditUsesDateDescriptionsOnlyForNonCuce(string $typeCode, string $expectedEs, string $expectedEn): void
    {
        $course = new CursoDetailReadModel('1', '657A', 'Nombre', 'Name', 'Original ES', 'Original EN', '2', '2022-23', $typeCode, '2022-07-25', '2022-07-29', '20', '1', '7', '2022', 'S');
        $get = $this->createMock(GetCursoUseCase::class);
        $get->method('execute')->willReturn(Result::ok($course));
        $form = $this->createMock(FormInterface::class);
        $form->method('createView')->willReturn(new FormView());
        $type = $this->createMock(CursoFormType::class);
        $type->expects(self::once())->method('createForm')->with(self::callback(static function (array $data) use ($expectedEs, $expectedEn): bool {
            return $data['desces'] === $expectedEs && $data['descen'] === $expectedEn;
        }));
        $type->method('getForm')->willReturn($form);
        $uimp = $this->createMock(UimpRepositoryInterface::class);
        $uimp->expects($typeCode === '51' ? self::never() : self::once())->method('findAllMeses')
            ->willReturn([(object) ['mes' => '7', 'desces' => 'julio', 'descen' => 'July']]);
        $controller = new class($this->createMock(CreateCursoUseCase::class), $get, $this->createMock(UpdateCursoUseCase::class), $type, new PlanPeriodoFormatter(), $uimp) extends CursoFormController {
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response { return new Response(); }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSuperUser(true);
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $request = Request::create('/cursos/1/editar');
        $request->attributes->set('codnum', '1');
        self::assertSame(200, $controller($request)->getStatusCode());
    }

    public function courseTypes(): array
    {
        return [['51', 'Original ES', 'Original EN'], ['13', 'CURSO del 25 al 29 de julio de 2022', 'COURSE from July 25 to 29, 2022']];
    }

    public function testInvalidFormDoesNotCallUseCase(): void
    {
        $create = $this->createMock(CreateCursoUseCase::class);
        $create->expects(self::never())->method('execute');
        $form = $this->createMock(FormInterface::class);
        $form->expects(self::once())->method('submit');
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(false);
        $form->method('createView')->willReturn(new FormView());
        $controller = $this->controller($create, $form);
        $request = Request::create('/cursos/nuevo', 'POST', ['curso_form' => ['tipo_codalf' => 'invalid']]);

        self::assertSame(200, $controller($request)->getStatusCode());
        self::assertArrayHasKey('form', $controller->renderData);
    }

    public function testValidFormSendsTransformedValuesToCreate(): void
    {
        $create = $this->createMock(CreateCursoUseCase::class);
        $create->expects(self::once())->method('execute')->with(self::callback(
            static function (CreateCursoCommand $command): bool {
                return $command->centro === '2' && $command->tipoCodalf === '51'
                    && $command->fechaInicio === '15/06/26' && $command->numhor === '50';
            }
        ))->willReturn(Result::ok());
        $form = $this->createMock(FormInterface::class);
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([
            'codalf' => '6662', 'any_anyaca' => '2026-27', 'centro' => '2',
            'tipo_codalf' => '51', 'fecha_inicio' => '15/06/26', 'numhor' => 50,
        ]);
        $controller = $this->controller($create, $form);
        self::assertTrue($controller(Request::create('/cursos/nuevo', 'POST'))->isRedirect('/cursos'));
    }

    public function testUseCaseFailureRendersFormWithoutSuccessMessage(): void
    {
        $create = $this->createMock(CreateCursoUseCase::class);
        $create->method('execute')->willReturn(Result::error('backoffice.cursos.messages.error'));
        $form = $this->createMock(FormInterface::class);
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([]);
        $form->expects(self::once())->method('addError');
        $form->method('createView')->willReturn(new FormView());
        $controller = $this->controller($create, $form);

        $response = $controller(Request::create('/cursos/nuevo', 'POST'));

        self::assertSame(200, $response->getStatusCode());
        self::assertArrayHasKey('form', $controller->renderData);
    }

    private function controller(CreateCursoUseCase $create, FormInterface $form): CursoFormController
    {
        $type = $this->createMock(CursoFormType::class);
        $type->expects(self::once())->method('createForm')->with(['centro' => '2', 'anio' => (int) date('Y'), 'any_anyaca' => '2026-27']);
        $type->method('getForm')->willReturn($form);
        $controller = new class($create, $this->createMock(GetCursoUseCase::class), $this->createMock(UpdateCursoUseCase::class), $type, new PlanPeriodoFormatter(), $this->createMock(UimpRepositoryInterface::class)) extends CursoFormController {
            /** @var array */
            public $renderData = [];
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSuperUser(true);
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $generator = $this->createMock(UrlGeneratorInterface::class);
        $generator->method('generate')->with('backoffice/cursos')->willReturn('/cursos');
        $controller->setSession($session);
        $controller->setTranslator($translator);
        $controller->setUrlGenerator($generator);
        return $controller;
    }
}
