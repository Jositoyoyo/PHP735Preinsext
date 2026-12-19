<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsUseCase;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsCommand;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPersistenceException;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\SearchPlanesUseCase;
use Backoffice\Presentation\Controller\Curso\CursoImportPlanesPreinsController;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class CursoImportPlanesPreinsControllerTest extends TestCase
{
    public function testPartialImportShowsWarningRatherThanSuccess(): void
    {
        $search = $this->createMock(SearchPlanesUseCase::class);
        $import = $this->createMock(ImportPlanesPreinsUseCase::class);
        $import->method('execute')->willReturn(Result::ok([
            'created' => 2, 'skipped' => 0,
            'failures' => [['code' => '6663', 'oracle_codes' => ['ORA-02291']]],
        ]));
        $session = new Session(new MockArraySessionStorage());
        $controller = $this->controller($search, $import, true, $session);
        $request = Request::create('/cursos/importar', 'POST', ['_token' => 'valid', 'anyo_academico' => '2026-27', 'curso_codigo' => '', 'selected' => [str_repeat('a', 64)]]);
        $request->attributes->set('periodoCodnum', '1');
        self::assertTrue($controller($request)->isRedirect());
        self::assertSame(['backoffice.cursos.import.import_results_with_errors'], $session->getFlashBag()->get('warning'));
        self::assertSame([], $session->getFlashBag()->get('success'));
    }

    public function testGetSearchUsesSelectedPeriodAndCode(): void
    {
        $search = $this->createMock(SearchPlanesUseCase::class);
        $search->expects(self::once())->method('execute')->with('1', '6662', '')->willReturn(Result::ok(['year' => '2026-27', 'items' => []]));
        $import = $this->createMock(ImportPlanesPreinsUseCase::class);
        $import->expects(self::never())->method('execute');
        $controller = $this->controller($search, $import, true);
        $request = Request::create('/cursos/importar?curso_codigo=6662');
        $request->attributes->set('periodoCodnum', '1');
        self::assertSame(200, $controller($request)->getStatusCode());
        self::assertTrue($controller->renderData['searched']);
        self::assertSame('2026-27', $controller->renderData['anyoAcademico']);
    }

    public function testValidPostPassesSessionYearAndSelectionToImport(): void
    {
        $id = str_repeat('a', 64);
        $search = $this->createMock(SearchPlanesUseCase::class);
        $import = $this->createMock(ImportPlanesPreinsUseCase::class);
        $import->expects(self::once())->method('execute')->with(self::callback(static function (ImportPlanesPreinsCommand $command) use ($id): bool {
            return $command->getPeriodoCodnum() === '1' && $command->getExpectedYear() === '2026-27'
                && $command->getCourseCode() === '6662' && $command->getSelected() === [$id];
        }))->willReturn(Result::ok(['created' => 1, 'skipped' => 0]));
        $controller = $this->controller($search, $import, true);
        $request = Request::create('/cursos/importar', 'POST', [
            '_token' => 'valid', 'anyo_academico' => '2026-27', 'curso_codigo' => '6662', 'selected' => [$id],
        ]);
        $request->attributes->set('periodoCodnum', '1');
        self::assertTrue($controller($request)->isRedirect('/cursos'));
    }

    public function testSearchFailureShowsSafeMessage(): void
    {
        $search = $this->createMock(SearchPlanesUseCase::class);
        $search->method('execute')->willThrowException(new \RuntimeException('private database details'));
        $controller = $this->controller($search, $this->createMock(ImportPlanesPreinsUseCase::class), true);
        $request = Request::create('/cursos/importar?curso_codigo=6662');
        $request->attributes->set('periodoCodnum', '1');
        self::assertSame(200, $controller($request)->getStatusCode());
        self::assertSame('backoffice.cursos.import.search_failed', $controller->renderData['error']);
    }

    /** @dataProvider importFailures */
    public function testImportFailuresShowAppropriateSafeMessage(\Throwable $exception, string $message): void
    {
        $search = $this->createMock(SearchPlanesUseCase::class);
        $import = $this->createMock(ImportPlanesPreinsUseCase::class);
        $import->method('execute')->willThrowException($exception);
        $session = new Session(new MockArraySessionStorage());
        $controller = $this->controller($search, $import, true, $session);
        $request = Request::create('/cursos/importar', 'POST', ['_token' => 'valid', 'anyo_academico' => '2026-27', 'curso_codigo' => '6662', 'selected' => [str_repeat('a', 64)]]);
        $request->attributes->set('periodoCodnum', '1');
        self::assertTrue($controller($request)->isRedirect());
        self::assertSame([$message], $session->getFlashBag()->get('danger'));
        self::assertSame([], $session->getFlashBag()->get('success'));
    }

    public function importFailures(): array
    {
        return [
            [new \RuntimeException('private database details'), 'backoffice.cursos.import.import_failure'],
            [new ImportPlanesPersistenceException('private database details'), 'backoffice.cursos.import.import_partial_failure'],
        ];
    }

    /** @dataProvider invalidPostCases */
    public function testRejectsInvalidPostBeforeImport(array $data, string $periodId, bool $superUser): void
    {
        $search = $this->createMock(SearchPlanesUseCase::class);
        $import = $this->createMock(ImportPlanesPreinsUseCase::class);
        $import->expects(self::never())->method('execute');
        $controller = $this->controller($search, $import, $superUser);
        $request = Request::create('/cursos/importar', 'POST', $data);
        $request->attributes->set('periodoCodnum', $periodId);
        self::assertTrue($controller($request)->isRedirect('/cursos'));
    }

    public function invalidPostCases(): array
    {
        return [
            'not superuser' => [['_token' => 'valid'], '1', false],
            'changed period' => [['_token' => 'valid'], '2', true],
            'invalid csrf' => [['_token' => 'bad'], '1', true],
            'changed year' => [['_token' => 'valid', 'anyo_academico' => '2025-26', 'selected' => [str_repeat('a', 64)]], '1', true],
            'empty selection' => [['_token' => 'valid', 'anyo_academico' => '2026-27'], '1', true],
        ];
    }

    private function controller(SearchPlanesUseCase $search, ImportPlanesPreinsUseCase $import, bool $superUser, ?Session $session = null): CursoImportPlanesPreinsController
    {
        $controller = new class($import, $search, $this->createMock(LoggerInterface::class)) extends CursoImportPlanesPreinsController {
            /** @var array */
            public $renderData = [];
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $session = $session ?: new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSuperUser($superUser);
        $admin->setSelectedPeriodoCodnum('1');
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $urls = $this->createMock(UrlGeneratorInterface::class);
        $urls->method('generate')->willReturn('/cursos');
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('isTokenValid')->willReturnCallback(static function (CsrfToken $token): bool { return $token->getValue() === 'valid'; });
        $controller->setSession($session);
        $controller->setTranslator($translator);
        $controller->setUrlGenerator($urls);
        $controller->setCsrfTokenManager($csrf);
        return $controller;
    }
}
