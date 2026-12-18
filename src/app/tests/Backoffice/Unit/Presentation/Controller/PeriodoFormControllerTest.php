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

class PeriodoFormControllerTest extends TestCase
{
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
