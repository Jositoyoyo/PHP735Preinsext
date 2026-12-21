<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Get\GetTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoDetailReadModel;
use Backoffice\Domain\Entity\TipoCurso\UxxiTipoCurso;
use Backoffice\Domain\Repository\TipoCurso\UxxiTipoCursoRepositoryInterface;
use Backoffice\Presentation\Controller\TipoCurso\TipoCreateFormController;
use Backoffice\Presentation\Controller\TipoCurso\TipoEditFormController;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormFactory;
use Backoffice\Presentation\Form\TipoCurso\TipoCursoFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Validator\Validation;
use Symfony\Contracts\Translation\TranslatorInterface;

class TipoCursoFormControllerTest extends TestCase
{
    public function testInvalidChoiceDoesNotCallUseCaseAndPreservesFields(): void
    {
        $create = $this->createMock(CreateTipoCursoUseCase::class);
        $create->expects(self::never())->method('execute');
        $controller = $this->controller($create, $this->createMock(GetTipoCursoUseCase::class), $this->createMock(UpdateTipoCursoUseCase::class));
        $response = $controller($this->request(['nomes' => 'Curso', 'tipo_codalf' => 'invalid']));
        self::assertSame(200, $response->getStatusCode());
        self::assertSame('Curso', $controller->renderData['form']['nomes']->vars['value']);
        self::assertCount(1, $controller->renderData['form']['tipo_codalf']->vars['errors']);
    }

    public function testCreatePassesSelectedCodeAndCheckbox(): void
    {
        $create = $this->createMock(CreateTipoCursoUseCase::class);
        $create->expects(self::once())->method('execute')->with(self::callback(static function (CreateTipoCursoCommand $command): bool {
            return $command->tipoCodalf === '48' && $command->activo && $command->anyAnyaca === '2026-27';
        }))->willReturn(Result::ok());
        $controller = $this->controller($create, $this->createMock(GetTipoCursoUseCase::class), $this->createMock(UpdateTipoCursoUseCase::class));
        self::assertTrue($controller($this->request(['nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '48', 'activo' => '1']))->isRedirect('/tipos'));
    }

    public function testDuplicateErrorIsShownOnTypeAndPreservesCode(): void
    {
        $create = $this->createMock(CreateTipoCursoUseCase::class);
        $message = 'backoffice.tipos_curso.messages.tipo_exists';
        $create->method('execute')->willReturn(Result::badRequest($message, null, ['errors' => ['tipo_codalf' => $message]]));
        $controller = $this->controller($create, $this->createMock(GetTipoCursoUseCase::class), $this->createMock(UpdateTipoCursoUseCase::class));
        $response = $controller($this->request(['nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '48']));
        self::assertSame(200, $response->getStatusCode());
        self::assertSame('Curso', $controller->renderData['form']['nomes']->vars['value']);
        self::assertCount(1, $controller->renderData['form']['tipo_codalf']->vars['errors']);
        self::assertSame($message, $controller->renderData['form']['tipo_codalf']->vars['errors'][0]->getMessage());
    }

    public function testGenerationFailureIsVisibleAsFormError(): void
    {
        $create = $this->createMock(CreateTipoCursoUseCase::class);
        $message = 'backoffice.tipos_curso.messages.code_generation_failed';
        $create->method('execute')->willReturn(Result::badRequest($message));
        $controller = $this->controller($create, $this->createMock(GetTipoCursoUseCase::class), $this->createMock(UpdateTipoCursoUseCase::class));
        $response = $controller($this->request(['nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '48']));
        self::assertSame(200, $response->getStatusCode());
        $form = $controller->renderData['form'];
        self::assertSame('Curso', $form['nomes']->vars['value']);
        self::assertCount(1, $form->vars['errors']);
        self::assertSame($message, $form->vars['errors'][0]->getMessage());
    }

    public function testEditKeepsHistoricalType(): void
    {
        $get = $this->createMock(GetTipoCursoUseCase::class);
        $get->method('execute')->with('2')->willReturn(Result::ok(new TipoCursoDetailReadModel('2', 'Curso', null, null, null, true, '99', '2025-26')));
        $update = $this->createMock(UpdateTipoCursoUseCase::class);
        $update->expects(self::once())->method('execute')->with('2', self::callback(static function (UpdateTipoCursoCommand $command): bool {
            return $command->tipoCodalf === '99' && !$command->activo && $command->anyAnyaca === '2025-26';
        }))->willReturn(Result::ok());
        $controller = $this->controller($this->createMock(CreateTipoCursoUseCase::class), $get, $update, true);
        $request = $this->request(['nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '99']);
        $request->attributes->set('codnum', '2');
        self::assertTrue($controller($request)->isRedirect('/tipos'));
    }

    public function testServerErrorDoesNotShowSuccess(): void
    {
        $create = $this->createMock(CreateTipoCursoUseCase::class);
        $create->method('execute')->willReturn(Result::error('server_error'));
        $controller = $this->controller($create, $this->createMock(GetTipoCursoUseCase::class), $this->createMock(UpdateTipoCursoUseCase::class));
        $response = $controller($this->request(['nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '48']));
        self::assertSame(200, $response->getStatusCode());
        self::assertSame('server_error', $controller->renderData['form']->vars['errors'][0]->getMessage());
        self::assertSame('Curso', $controller->renderData['form']['nomes']->vars['value']);
    }

    public function testEditFormLoadsStoredValues(): void
    {
        $get = $this->createMock(GetTipoCursoUseCase::class);
        $get->method('execute')->with('2')->willReturn(Result::ok(new TipoCursoDetailReadModel('2', 'Guardado', 'Saved', 'Descripción', 'Description', false, '99', '2025-26')));
        $controller = $this->controller($this->createMock(CreateTipoCursoUseCase::class), $get, $this->createMock(UpdateTipoCursoUseCase::class), true);
        $request = Request::create('/tipos/2/editar', 'GET');
        $request->attributes->set('codnum', '2');
        self::assertSame(200, $controller($request)->getStatusCode());
        self::assertSame('Guardado', $controller->renderData['form']['nomes']->vars['value']);
        self::assertSame('99', $controller->renderData['form']['tipo_codalf']->vars['value']);
        self::assertSame('2025-26', $controller->renderData['anyoAcademico']);
    }

    public function testEditFailureRendersFieldErrors(): void
    {
        $get = $this->createMock(GetTipoCursoUseCase::class);
        $get->method('execute')->willReturn(Result::ok(new TipoCursoDetailReadModel('2', 'Curso', 'Course', 'Descripcion', 'Description', true, '99', '2025-26')));
        $update = $this->createMock(UpdateTipoCursoUseCase::class);
        $update->method('execute')->willReturn(Result::badRequest('duplicate', null, ['errors' => ['tipo_codalf' => 'duplicate']]));
        $controller = $this->controller($this->createMock(CreateTipoCursoUseCase::class), $get, $update, true);
        $request = $this->request(['nomes' => 'Modificado', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '99']);
        $request->attributes->set('codnum', '2');
        self::assertSame(200, $controller($request)->getStatusCode());
        self::assertSame('Modificado', $controller->renderData['form']['nomes']->vars['value']);
        self::assertSame('duplicate', $controller->renderData['form']['tipo_codalf']->vars['errors'][0]->getMessage());
    }

    public function testMissingTypeRedirectsWithoutUpdate(): void
    {
        $get = $this->createMock(GetTipoCursoUseCase::class);
        $get->method('execute')->willReturn(Result::notFound('not_found'));
        $update = $this->createMock(UpdateTipoCursoUseCase::class);
        $update->expects(self::never())->method('execute');
        $controller = $this->controller($this->createMock(CreateTipoCursoUseCase::class), $get, $update, true);
        $request = $this->request([]);
        $request->attributes->set('codnum', '2');
        self::assertTrue($controller($request)->isRedirect('/tipos'));
    }

    /** @dataProvider controllerKinds */
    public function testNonSuperuserCannotUseControllers(bool $isEdit): void
    {
        $create = $this->createMock(CreateTipoCursoUseCase::class);
        $create->expects(self::never())->method('execute');
        $get = $this->createMock(GetTipoCursoUseCase::class);
        $get->expects(self::never())->method('execute');
        $update = $this->createMock(UpdateTipoCursoUseCase::class);
        $update->expects(self::never())->method('execute');
        $controller = $this->controller($create, $get, $update, $isEdit, false);
        self::assertTrue($controller($this->request([]))->isRedirect('/tipos'));
    }

    public function controllerKinds(): array { return [[false], [true]]; }

    private function request(array $data): Request
    {
        return Request::create('/tipos/editar', 'POST', ['tipo_curso_form' => $data]);
    }

    private function controller(CreateTipoCursoUseCase $create, GetTipoCursoUseCase $get, UpdateTipoCursoUseCase $update, bool $isEdit = false, bool $superUser = true)
    {
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new TipoCursoFormFactory())->getFormFactory();
        $repository = $this->createMock(UxxiTipoCursoRepositoryInterface::class);
        $repository->method('findAll')->willReturn([new UxxiTipoCurso('48', 'Español', null)]);
        $type = new TipoCursoFormType($factory, $repository);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $type->setTranslator($translator);
        if ($isEdit) {
            $controller = new class($update, $get, $type) extends TipoEditFormController {
                public $renderData = [];
                public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
                {
                    $this->renderData = $data;
                    return new Response('', $status, $headers);
                }
            };
        } else {
            $controller = new class($create, $type) extends TipoCreateFormController {
            /** @var array */
            public $renderData = [];
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
            };
        }
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSuperUser($superUser);
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $urls = $this->createMock(UrlGeneratorInterface::class);
        $urls->method('generate')->with('backoffice/tipos_curso')->willReturn('/tipos');
        $controller->setSession($session);
        $controller->setTranslator($translator);
        $controller->setUrlGenerator($urls);
        return $controller;
    }
}
