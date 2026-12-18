<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\ImportTasasFromUxxiCommand;
use Backoffice\Application\UseCase\Tasa\ImportFromUxxi\ImportTasasFromUxxiUseCase;
use Backoffice\Presentation\Controller\Tasa\TasaImportFromUxxiController;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class TasaImportFromUxxiControllerTest extends TestCase
{
    public function testUnauthorizedRequestDoesNotReachUseCase(): void
    {
        $useCase = $this->createMock(ImportTasasFromUxxiUseCase::class);
        $useCase->expects(self::never())->method('execute');
        $controller = $this->controller($useCase, false, true);

        self::assertTrue($controller($this->request())->isRedirect());
    }

    public function testInvalidCsrfDoesNotReachUseCase(): void
    {
        $useCase = $this->createMock(ImportTasasFromUxxiUseCase::class);
        $useCase->expects(self::never())->method('execute');
        $controller = $this->controller($useCase, true, false);

        self::assertTrue($controller($this->request())->isRedirect());
    }

    public function testValidAuthorizedRequestBuildsCommandAfterCsrfValidation(): void
    {
        $useCase = $this->createMock(ImportTasasFromUxxiUseCase::class);
        $useCase->expects(self::once())
            ->method('execute')
            ->with(self::callback(static function (ImportTasasFromUxxiCommand $command): bool {
                return $command->getAnyoAcademico() === '2026-27'
                    && $command->getCursoCodigo() === 'A001'
                    && $command->getSelectionIds() === ['selection']
                    && $command->getConceptoPresupuesto() === 'MATRICULA'
                    && $command->getAmbitoPresupuesto() === 'GENERAL';
            }))
            ->willReturn(Result::badRequest('backoffice.tasas.messages.import_selection_invalid'));
        $controller = $this->controller($useCase, true, true);

        self::assertTrue($controller($this->request())->isRedirect());
    }

    private function request(): Request
    {
        return Request::create('/tasas/importar', 'POST', [
            '_token' => 'token',
            'anyo_academico' => '2026-27',
            'curso_codigo' => 'A001',
            'selected' => ['selection'],
            'concepto_presupuesto' => 'MATRICULA',
            'ambito_presupuesto' => 'CEFE',
        ]);
    }

    private function controller(
        ImportTasasFromUxxiUseCase $useCase,
        bool $superUser,
        bool $validCsrf
    ): TasaImportFromUxxiController {
        $controller = new class($useCase, $superUser) extends TasaImportFromUxxiController {
            /** @var bool */
            private $superUser;

            public function __construct(ImportTasasFromUxxiUseCase $useCase, bool $superUser)
            {
                parent::__construct($useCase);
                $this->superUser = $superUser;
            }

            public function isSuperUser(): bool
            {
                return $this->superUser;
            }
        };

        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('isTokenValid')->willReturn($validCsrf);
        $controller->setCsrfTokenManager($csrf);
        $session = new Session(new MockArraySessionStorage());
        $admin = \Backoffice\Presentation\Session\AdminSessionData::empty();
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);

        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->willReturn('/redirect');
        $controller->setUrlGenerator($urlGenerator);

        return $controller;
    }
}
