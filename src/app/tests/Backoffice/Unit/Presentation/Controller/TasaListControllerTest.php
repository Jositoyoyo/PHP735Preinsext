<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\ReadModel\Tasa\TasaListResultReadModel;
use Backoffice\Application\UseCase\Tasa\Listing\ListTasasUseCase;
use Backoffice\Application\UseCase\Tasa\Listing\TasaListCriteria;
use Backoffice\Presentation\Controller\Tasa\TasaListController;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class TasaListControllerTest extends TestCase
{
    public function testSessionYearOverridesQueryParameter(): void
    {
        $useCase = $this->createMock(ListTasasUseCase::class);
        $useCase->expects(self::once())->method('executeAll')->with(self::callback(static function (TasaListCriteria $criteria): bool {
            return $criteria->getAnyoAcademico() === '2026-27' && $criteria->getImporteMinCents() === '0';
        }))->willReturn(Result::ok(new TasaListResultReadModel([], 0)));
        $controller = new class($useCase) extends TasaListController {
            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                return new Response('', $status, $headers);
            }
        };
        $session = new Session(new MockArraySessionStorage());
        $admin = AdminSessionData::empty();
        $admin->setSelectedPeriodoAnyoAcademico('2026-27');
        $session->set('backoffice_session', $admin);
        $controller->setSession($session);
        self::assertSame(200, $controller(Request::create('/tasas', 'GET', ['anyo_academico' => '2020-21', 'importe_min' => '0']))->getStatusCode());
    }
}
