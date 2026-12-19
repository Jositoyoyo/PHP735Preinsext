<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\Abstractions\Persistence\Tasa\TasaFormChoicesRepositoryInterface;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaUseCase;
use Backoffice\Application\UseCase\Tasa\Get\GetTasaUseCase;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaUseCase;
use Backoffice\Domain\Entity\Tasa\Tasa;
use Backoffice\Domain\Repository\Tasa\TasaRepositoryInterface;
use Backoffice\Presentation\Controller\Tasa\TasaCreateFormController;
use Backoffice\Presentation\Controller\Tasa\TasaEditFormController;
use Backoffice\Presentation\Form\Tasa\TasaFormFactory;
use Backoffice\Presentation\Form\Tasa\TasaFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Validation\ValidatorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Validator\Validation;
use Symfony\Contracts\Translation\TranslatorInterface;

class TasaFormControllerTest extends TestCase
{
    public function testValidCreateSubmitsSelectedCodeAndExactAmount(): void
    {
        $create = $this->createMock(CreateTasaUseCase::class);
        $create->expects(self::once())->method('execute')->with(self::callback(static function (CreateTasaCommand $command): bool {
            return $command->cursoCodigo === 'MNA' && $command->anyoAcademico === '2026-27' && $command->importe === '125,50' && $command->ambitoPresupuesto === 'GENERAL';
        }))->willReturn(Result::created(null, 'saved'));
        $controller = $this->createController($create);
        self::assertTrue($controller($this->request($this->data()))->isRedirect('/tasas'));
    }

    public function testRequiredFieldsAndCurrencyErrorsDoNotSave(): void
    {
        $repository = $this->createMock(TasaRepositoryInterface::class);
        $repository->expects(self::never())->method('save');
        $controller = $this->createController(new CreateTasaUseCase($repository, ValidatorFactory::create()));
        $request = $this->request(array_merge($this->data(), ['descripcionIngles' => '', 'conceptoPresupuesto' => '', 'importe' => '1.234']));
        self::assertSame(200, $controller($request)->getStatusCode());
        $form = $controller->renderData['form'];
        foreach (['descripcionIngles', 'conceptoPresupuesto', 'importe'] as $field) {
            self::assertGreaterThan(0, count($form[$field]->vars['errors']));
        }
    }

    /** @dataProvider invalidInputs */
    public function testInvalidChoiceOrTokenNeverReachesUseCase(array $overrides): void
    {
        $create = $this->createMock(CreateTasaUseCase::class);
        $create->expects(self::never())->method('execute');
        $controller = $this->createController($create);
        self::assertSame(200, $controller($this->request(array_merge($this->data(), $overrides)))->getStatusCode());
    }

    public function testEditAcceptsOnlyTrustedHistoricalChoices(): void
    {
        $get = $this->createMock(GetTasaUseCase::class);
        $get->method('execute')->willReturn(Result::ok(Tasa::manual('9999', '2020-21', 'Tasa', '48.00', 'Fee', null, 'OTRO', 'CEFE')));
        $update = $this->createMock(UpdateTasaUseCase::class);
        $update->expects(self::once())->method('execute')->with('5', self::callback(static function (UpdateTasaCommand $command): bool {
            return $command->cursoCodigo === '9999' && $command->anyoAcademico === '2020-21' && $command->ambitoPresupuesto === 'GENERAL';
        }))->willReturn(Result::ok(null, 'saved'));
        $controller = new class($update, $get, $this->formType()) extends TasaEditFormController {
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response { return new Response('', $status, $headers); }
        };
        $this->configureController($controller);
        $request = $this->request(array_merge($this->data(), ['cursoCodigo' => '9999', 'anyoAcademico' => '2020-21']));
        $request->attributes->set('id', '5');
        self::assertTrue($controller($request)->isRedirect('/tasas'));
    }

    public function testImportedFeeKeepsItsIdentifiersDuringEdit(): void
    {
        $get = $this->createMock(GetTasaUseCase::class);
        $get->method('execute')->willReturn(Result::ok(Tasa::imported('7', '9999', '2020-21', 'Tasa', '48.00', 'Fee')));
        $update = $this->createMock(UpdateTasaUseCase::class);
        $update->expects(self::once())->method('execute')->with('5', self::callback(static function (UpdateTasaCommand $command): bool {
            return $command->cursoCodigo === '9999' && $command->anyoAcademico === '2020-21';
        }))->willReturn(Result::ok(null, 'saved'));
        $controller = new class($update, $get, $this->formType()) extends TasaEditFormController {
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response { return new Response('', $status, $headers); }
        };
        $this->configureController($controller);
        $request = $this->request($this->data());
        $request->attributes->set('id', '5');
        self::assertTrue($controller($request)->isRedirect('/tasas'));
    }

    public function invalidInputs(): array
    {
        return ['course' => [['cursoCodigo' => '9999']], 'scope tampering' => [['ambitoPresupuesto' => 'CEFE']], 'csrf' => [['_token' => 'wrong']]];
    }

    private function data(): array
    {
        return ['_token' => 'valid', 'anyoAcademico' => '2099-00', 'importe' => '125,50', 'descripcion' => 'Tasa', 'descripcionIngles' => 'Fee', 'conceptoPresupuesto' => 'OTRO'];
    }

    private function request(array $data): Request
    {
        return Request::create('/tasas', 'POST', ['form' => $data]);
    }

    private function createController(CreateTasaUseCase $create): TasaCreateFormController
    {
        $controller = new class($create, $this->formType()) extends TasaCreateFormController {
            /** @var array */
            public $renderData = [];
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response { $this->renderData = $data; return new Response('', $status, $headers); }
        };
        $this->configureController($controller);
        return $controller;
    }

    private function configureController($controller): void
    {
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSuperUser(true);
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $urls = $this->createMock(UrlGeneratorInterface::class);
        $urls->method('generate')->with('backoffice/tasas')->willReturn('/tasas');
        $controller->setSession($session);
        $controller->setTranslator($translator);
        $controller->setUrlGenerator($urls);
    }

    private function formType(): TasaFormType
    {
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('getToken')->willReturn(new CsrfToken('form', 'valid'));
        $csrf->method('isTokenValid')->willReturnCallback(static function (CsrfToken $token): bool { return $token->getValue() === 'valid'; });
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension($csrf))
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType(new TasaFormFactory())->getFormFactory();
        $choices = $this->createMock(TasaFormChoicesRepositoryInterface::class);
        $choices->method('findCourseCodes')->willReturn(['6662', '6663']);
        $choices->method('findAcademicYears')->willReturn(['2026-27']);
        $type = new TasaFormType($factory, $choices);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $type->setTranslator($translator);
        return $type;
    }
}
