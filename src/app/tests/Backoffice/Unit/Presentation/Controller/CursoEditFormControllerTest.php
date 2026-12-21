<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;
use Backoffice\Application\UseCase\Curso\Get\GetCursoUseCase;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoCommand;
use Backoffice\Application\UseCase\Curso\Update\UpdateCursoUseCase;
use Backoffice\Presentation\Controller\Curso\CursoEditFormController;
use Backoffice\Presentation\Form\Curso\CursoFormFactory;
use Backoffice\Presentation\Form\Curso\CursoFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Security\Csrf\TokenStorage\SessionTokenStorage;
use Symfony\Component\Validator\Validation;
use Symfony\Contracts\Translation\TranslatorInterface;

class CursoEditFormControllerTest extends TestCase
{
    public function testEditLoadsSavedDescriptionsIntoFormFields(): void
    {
        $curso = $this->createMock(CursoDetailReadModel::class);
        $curso->method('getDesces')->willReturn('Descripción guardada');
        $curso->method('getDescen')->willReturn('Saved description');
        $curso->method('getTipoCursoCodnum')->willReturn('42');
        $get = $this->createMock(GetCursoUseCase::class);
        $get->method('execute')->with('4')->willReturn(Result::ok($curso));
        $form = $this->createMock(FormInterface::class);
        $form->expects(self::never())->method('submit');
        $form->method('createView')->willReturn(new FormView());
        $type = $this->createMock(CursoFormType::class);
        $type->expects(self::once())->method('createForm')->with(self::callback(static function (array $data): bool {
            return $data['desces'] === 'Descripción guardada' && $data['descen'] === 'Saved description' && $data['tipo_codnum'] === '42';
        }));
        $type->method('getForm')->willReturn($form);
        $controller = new class($get, $this->createMock(UpdateCursoUseCase::class), $type) extends CursoEditFormController {
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                return new Response('', $status, $headers);
            }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSuperUser(true);
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $request = Request::create('/cursos/4/editar');
        $request->attributes->set('codnum', '4');

        self::assertSame(200, $controller($request)->getStatusCode());
    }

    public function testValidSubmissionUpdatesSelectedCourse(): void
    {
        $get = $this->getCase();
        $update = $this->createMock(UpdateCursoUseCase::class);
        $update->expects(self::once())->method('execute')->with('4', self::callback(static function (UpdateCursoCommand $command): bool {
            return $command->tipoCodnum === '42' && $command->anyAnyaca === '2026-27';
        }))->willReturn(Result::ok());
        $form = $this->mockForm(true);
        $form->method('getData')->willReturn(['tipo_codnum' => '42', 'any_anyaca' => '2026-27']);
        $type = $this->formType($form);
        $controller = $this->controller($get, $update, $type);
        self::assertTrue($controller($this->request())->isRedirect('/cursos'));
    }

    public function testInvalidFormIsRenderedWithoutUpdating(): void
    {
        $update = $this->createMock(UpdateCursoUseCase::class);
        $update->expects(self::never())->method('execute');
        $form = $this->mockForm(false);
        $controller = $this->controller($this->getCase(), $update, $this->formType($form));
        self::assertSame(200, $controller($this->request())->getStatusCode());
        self::assertTrue($controller->renderData['isEdit']);
        self::assertInstanceOf(CursoDetailReadModel::class, $controller->renderData['curso']);
    }

    public function testUseCaseFieldErrorsAreAttachedAndFormIsRendered(): void
    {
        $update = $this->createMock(UpdateCursoUseCase::class);
        $update->method('execute')->willReturn(Result::badRequest('invalid', null, ['errors' => ['tipo_codnum' => 'invalid']]));
        $form = $this->mockForm(true);
        $form->method('getData')->willReturn(['tipo_codnum' => '42']);
        $type = $this->formType($form);
        $type->expects(self::once())->method('setErrorsList')->with(['tipo_codnum' => 'invalid']);
        $controller = $this->controller($this->getCase(), $update, $type);
        self::assertSame(200, $controller($this->request())->getStatusCode());
        self::assertArrayHasKey('form', $controller->renderData);
    }

    public function testUseCaseGeneralErrorIsAttachedToForm(): void
    {
        $update = $this->createMock(UpdateCursoUseCase::class);
        $update->method('execute')->willReturn(Result::error('backoffice.cursos.messages.error'));
        $form = $this->mockForm(true);
        $form->method('getData')->willReturn(['tipo_codnum' => '42']);
        $form->expects(self::once())->method('addError')->with(self::callback(static function ($error): bool {
            return $error->getMessage() === 'backoffice.cursos.messages.error';
        }));
        $controller = $this->controller($this->getCase(), $update, $this->formType($form));
        self::assertSame(200, $controller($this->request())->getStatusCode());
    }

    public function testMissingCourseRedirectsWithoutSubmitting(): void
    {
        $get = $this->createMock(GetCursoUseCase::class);
        $get->method('execute')->with('4')->willReturn(Result::notFound('not_found'));
        $update = $this->createMock(UpdateCursoUseCase::class);
        $update->expects(self::never())->method('execute');
        $type = $this->createMock(CursoFormType::class);
        $type->expects(self::never())->method('createForm');
        self::assertTrue($this->controller($get, $update, $type)($this->request())->isRedirect('/cursos'));
    }

    public function testNonSuperuserCannotUpdate(): void
    {
        $get = $this->createMock(GetCursoUseCase::class);
        $get->expects(self::never())->method('execute');
        $update = $this->createMock(UpdateCursoUseCase::class);
        $update->expects(self::never())->method('execute');
        $controller = $this->controller($get, $update, $this->createMock(CursoFormType::class), false);
        self::assertTrue($controller($this->request())->isRedirect('/cursos'));
    }

    /** @dataProvider csrfCases */
    public function testRealFormValidatesCsrfAndKeepsSavedAcademicYear(bool $validToken): void
    {
        $session = new Session(new MockArraySessionStorage());
        $request = new Request();
        $request->setSession($session);
        $stack = new RequestStack();
        $stack->push($request);
        $csrf = new CsrfTokenManager(null, new SessionTokenStorage($stack));
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension($csrf))
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new CursoFormFactory())->getFormFactory();
        $form = $factory->create(CursoFormFactory::class, ['any_anyaca' => '2026-27'], [
            'anyos' => ['2026-27' => '2026-27'], 'tipos' => ['42' => 'Tipo'], 'centros' => ['2' => 'Centro'],
            'semanas' => ['2' => 'Dos'], 'meses' => ['6' => 'Junio'], 'semanas_activas' => ['2'],
        ]);
        $token = $validToken ? $form->createView()['_token']->vars['value'] : 'invalid';
        $update = $this->createMock(UpdateCursoUseCase::class);
        if ($validToken) {
            $update->expects(self::once())->method('execute')->with('4', self::callback(static function (UpdateCursoCommand $command): bool {
                return $command->anyAnyaca === '2026-27';
            }))->willReturn(Result::ok());
        } else {
            $update->expects(self::never())->method('execute');
        }
        $controller = $this->controller($this->getCase(), $update, $this->formType($form));
        $post = $this->request(['_token' => $token, 'codalf' => 'A', 'nomes' => 'Nombre', 'nomen' => 'Name',
            'centro' => '2', 'any_anyaca' => '2030-31', 'tipo_codnum' => '42', 'fecha_inicio' => '2026-06-15',
            'fecha_fin' => '2026-06-26', 'numhor' => '50', 'num_semanas' => '2', 'mes' => '6', 'anio' => '2026']);
        $response = $controller($post);
        self::assertSame($validToken, $response->isRedirect('/cursos'));
        if (!$validToken) {
            self::assertGreaterThan(0, count($form->getErrors(true)));
            self::assertSame('A', $form->get('codalf')->getData());
            self::assertSame('2026-27', $form->get('any_anyaca')->getData());
        }
    }

    public function csrfCases(): array { return [[true], [false]]; }

    private function getCase(): GetCursoUseCase
    {
        $curso = $this->createMock(CursoDetailReadModel::class);
        $curso->method('getAnyAnyaca')->willReturn('2026-27');
        $curso->method('getTipoCursoCodnum')->willReturn('42');
        $get = $this->createMock(GetCursoUseCase::class);
        $get->method('execute')->with('4')->willReturn(Result::ok($curso));
        return $get;
    }

    private function mockForm(bool $valid): FormInterface
    {
        $form = $this->createMock(FormInterface::class);
        $form->expects(self::once())->method('submit');
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn($valid);
        $form->method('createView')->willReturn(new FormView());
        return $form;
    }

    private function formType(FormInterface $form): CursoFormType
    {
        $type = $this->createMock(CursoFormType::class);
        $type->expects(self::once())->method('createForm')->with(self::callback(static function (array $data): bool {
            return $data['any_anyaca'] === '2026-27' && $data['tipo_codnum'] === '42';
        }));
        $type->method('getForm')->willReturn($form);
        return $type;
    }

    private function controller(GetCursoUseCase $get, UpdateCursoUseCase $update, CursoFormType $type, bool $superUser = true): CursoEditFormController
    {
        $controller = new class($get, $update, $type) extends CursoEditFormController {
            public $renderData = [];
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSuperUser($superUser);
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

    private function request(array $data = []): Request
    {
        $request = Request::create('/cursos/4/editar', 'POST', ['curso_form' => $data]);
        $request->attributes->set('codnum', '4');
        return $request;
    }
}
