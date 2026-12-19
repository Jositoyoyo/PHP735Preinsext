<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Periodo\Create\CreatePeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Get\GetPeriodoUseCase;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoUseCase;
use Backoffice\Domain\Repository\Periodo\PeriodoRepositoryInterface;
use Backoffice\Presentation\Controller\Periodo\PeriodoFormController;
use Backoffice\Presentation\Form\Periodo\PeriodoFormFactory;
use Backoffice\Presentation\Form\Periodo\PeriodoFormType;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Backoffice\Presentation\Session\AdminSessionData;
use Backoffice\Domain\Entity\Periodo\Periodo;
use Backoffice\Application\UseCase\Periodo\Update\UpdatePeriodoCommand;
use Symfony\Component\Form\FormView;

class PeriodoFormControllerTest extends TestCase
{
    public function testEditingSelectedPeriodRefreshesSessionYear(): void
    {
        $old = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $updated = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2028-29', false);
        $get = $this->createMock(GetPeriodoUseCase::class);
        $get->method('execute')->willReturn(Result::ok($old));
        $update = $this->createMock(UpdatePeriodoUseCase::class);
        $update->method('execute')->willReturn(Result::ok($updated));
        $form = $this->createMock(FormInterface::class);
        $type = $this->createMock(PeriodoFormType::class);
        $type->method('getForm')->willReturn($form);
        $controller = new PeriodoFormController($this->createMock(CreatePeriodoUseCase::class), $get, $update, $type);
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSelectedPeriodoCodnum('1');
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $urls = $this->createMock(UrlGeneratorInterface::class);
        $urls->method('generate')->willReturn('/periodos');
        $controller->setUrlGenerator($urls);
        $request = Request::create('/periodos/1/editar', 'POST', ['periodo_form' => ['anyo_academico' => '2028-29']]);
        $request->attributes->set('codnum', '1');
        self::assertTrue($controller($request)->isRedirect('/periodos'));
        self::assertSame('2028-29', $session->get('backoffice_session')->getSelectedPeriodoAnyoAcademico());
    }

    public function testEditPassesSubmittedYearToValidation(): void
    {
        $period = new Periodo('1', 'Periodo', new \DateTime('2026-01-01'), new \DateTime('2026-12-31'), '2026-27', false);
        $get = $this->createMock(GetPeriodoUseCase::class);
        $get->method('execute')->willReturn(Result::ok($period));
        $update = $this->createMock(UpdatePeriodoUseCase::class);
        $update->expects(self::once())->method('execute')->with('1', self::callback(static function (UpdatePeriodoCommand $command): bool {
            return $command->anyoAcademico === '2028-29';
        }))->willReturn(Result::badRequest('error'));
        $form = $this->createMock(FormInterface::class);
        $form->expects(self::once())->method('submit')->with(self::callback(static function (array $data): bool {
            return $data['anyo_academico'] === '2028-29';
        }));
        $form->method('createView')->willReturn(new FormView());
        $type = $this->createMock(PeriodoFormType::class);
        $type->method('getForm')->willReturn($form);
        $controller = new class($this->createMock(CreatePeriodoUseCase::class), $get, $update, $type) extends PeriodoFormController {
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                return new Response();
            }
        };
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $request = Request::create('/periodos/1/editar', 'POST', ['periodo_form' => ['anyo_academico' => '2028-29']]);
        $request->attributes->set('codnum', '1');
        self::assertSame(200, $controller($request)->getStatusCode());
    }

    /** @dataProvider createdPeriodRedirects */
    public function testCreatedPeriodRedirectsAccordingToSelection(?string $id, ?string $year, string $expected): void
    {
        $create = $this->createMock(CreatePeriodoUseCase::class);
        $create->method('execute')->willReturn(Result::ok());
        $form = $this->createMock(FormInterface::class);
        $type = $this->createMock(PeriodoFormType::class);
        $type->method('getForm')->willReturn($form);
        $controller = new PeriodoFormController($create, $this->createMock(GetPeriodoUseCase::class), $this->createMock(UpdatePeriodoUseCase::class), $type);
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSelectedPeriodoCodnum($id);
        $admin->setSelectedPeriodoAnyoAcademico($year);
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $urls = $this->createMock(UrlGeneratorInterface::class);
        $urls->method('generate')->willReturnCallback(static function (string $route): string { return $route === 'backoffice/panel' ? '/panel' : '/periodos'; });
        $controller->setUrlGenerator($urls);
        self::assertTrue($controller(Request::create('/periodos/crear', 'POST'))->isRedirect($expected));
    }

    public function createdPeriodRedirects(): array
    {
        return [[null, null, '/panel'], ['1', '', '/panel'], ['1', '2026-27', '/periodos']];
    }

    public function testInvalidFieldsAreShownSeparatelyAndInputIsPreserved(): void
    {
        $repository = $this->createMock(PeriodoRepositoryInterface::class);
        $repository->expects(self::never())->method('create');
        $create = new CreatePeriodoUseCase($repository, ValidatorFactory::create());
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addType(new PeriodoFormFactory())->getFormFactory();
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $type = new PeriodoFormType($factory);
        $type->setTranslator($translator);
        $controller = new class($create, $this->createMock(GetPeriodoUseCase::class), $this->createMock(UpdatePeriodoUseCase::class), $type) extends PeriodoFormController {
            /** @var array */
            public $renderData = [];
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $response = $controller(Request::create('/periodos/crear', 'POST', ['periodo_form' => [
            'descripcion' => 'Periodo nuevo', 'anyo_academico' => '2026',
            'fecha_desde' => '2026-01-18', 'fecha_hasta' => '',
        ]]));
        self::assertSame(200, $response->getStatusCode());
        $view = $controller->renderData['form'];
        self::assertSame('Periodo nuevo', $view['descripcion']->vars['value']);
        self::assertSame('2026', $view['anyo_academico']->vars['value']);
        self::assertSame('2026-01-18', $view['fecha_desde']->vars['value']);
        self::assertCount(0, $view['descripcion']->vars['errors']);
        self::assertCount(0, $view['fecha_desde']->vars['errors']);
        self::assertSame('backoffice.periodos.messages.anyo_invalid', $view['anyo_academico']->vars['errors'][0]->getMessage());
        self::assertSame('backoffice.periodos.messages.fecha_required', $view['fecha_hasta']->vars['errors'][0]->getMessage());
    }

    public function testDuplicateYearIsShownAndSubmittedValuesArePreserved(): void
    {
        $create = $this->createMock(CreatePeriodoUseCase::class);
        $create->expects(self::once())->method('execute')->willReturn(Result::badRequest('backoffice.periodos.messages.anyo_exists'));
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addType(new PeriodoFormFactory())
            ->getFormFactory();
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $type = new PeriodoFormType($factory);
        $type->setTranslator($translator);
        $controller = new class($create, $this->createMock(GetPeriodoUseCase::class), $this->createMock(UpdatePeriodoUseCase::class), $type) extends PeriodoFormController {
            /** @var array */
            public $renderData = [];
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $request = Request::create('/periodos/crear', 'POST', ['periodo_form' => [
            'descripcion' => 'Periodo nuevo', 'anyo_academico' => '2026-27',
            'fecha_desde' => '2026-01-18', 'fecha_hasta' => '2026-09-12',
        ]]);

        self::assertSame(200, $controller($request)->getStatusCode());
        $view = $controller->renderData['form'];
        self::assertSame('Periodo nuevo', $view['descripcion']->vars['value']);
        self::assertSame('2026-27', $view['anyo_academico']->vars['value']);
        self::assertSame('2026-01-18', $view['fecha_desde']->vars['value']);
        self::assertCount(1, $view['anyo_academico']->vars['errors']);
        self::assertSame('backoffice.periodos.messages.anyo_exists', $view['anyo_academico']->vars['errors'][0]->getMessage());
        self::assertCount(0, $view['descripcion']->vars['errors']);
    }
}
