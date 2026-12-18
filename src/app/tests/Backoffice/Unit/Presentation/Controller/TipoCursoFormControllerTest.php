<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Create\CreateTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Get\GetTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Update\UpdateTipoCursoUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Entity\TipoCurso\UxxiTipoCurso;
use Backoffice\Domain\Repository\TipoCurso\UxxiTipoCursoRepositoryInterface;
use Backoffice\Presentation\Controller\TipoCurso\TipoCursoFormController;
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
            return $command->tipoCodalf === '48' && $command->activo && $command->codalf === null;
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
        $get->method('execute')->with('2')->willReturn(Result::ok(TipoCurso::create('2', 'CEFE', 'Curso', null, null, null, 'S', '99')));
        $update = $this->createMock(UpdateTipoCursoUseCase::class);
        $update->expects(self::once())->method('execute')->with('2', self::callback(static function (UpdateTipoCursoCommand $command): bool {
            return $command->tipoCodalf === '99' && !$command->activo;
        }))->willReturn(Result::ok());
        $controller = $this->controller($this->createMock(CreateTipoCursoUseCase::class), $get, $update);
        $request = $this->request(['nomes' => 'Curso', 'nomen' => 'Course', 'desces' => 'Descripcion', 'descen' => 'Description', 'tipo_codalf' => '99']);
        $request->attributes->set('codnum', '2');
        self::assertTrue($controller($request)->isRedirect('/tipos'));
    }

    private function request(array $data): Request
    {
        return Request::create('/tipos/editar', 'POST', ['tipo_curso_form' => $data]);
    }

    private function controller(CreateTipoCursoUseCase $create, GetTipoCursoUseCase $get, UpdateTipoCursoUseCase $update): TipoCursoFormController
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
        $controller = new class($create, $get, $update, $type) extends TipoCursoFormController {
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
        $session->set('backoffice_session', $admin);
        $urls = $this->createMock(UrlGeneratorInterface::class);
        $urls->method('generate')->with('backoffice/tipos_curso')->willReturn('/tipos');
        $controller->setSession($session);
        $controller->setTranslator($translator);
        $controller->setUrlGenerator($urls);
        return $controller;
    }
}
