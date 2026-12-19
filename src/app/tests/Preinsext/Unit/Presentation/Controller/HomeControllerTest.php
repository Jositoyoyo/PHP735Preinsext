<?php

namespace Tests\Preinsext\Unit\Presentation\Controller;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\SolicitudCursoRepositoryInterface;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Presentation\Controller\Home\HomeController;
use Preinsext\Presentation\Session\PreinsextSessionService;
use Symfony\Component\HttpFoundation\Response;

class HomeControllerTest extends TestCase
{
    public function testLoadsSubmittedApplicationsAndCurrentDraftForSessionIdentity(): void
    {
        $items = [new \stdClass()];
        $draft = $this->createMock(Solicitud::class);
        $courses = $this->createMock(SolicitudCursoRepositoryInterface::class);
        $courses->expects(self::once())->method('findByNoBorradorByTipoDocNumDoc')->with('NIF', '12345678Z')->willReturn($items);
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->expects(self::once())->method('findOneBorradorByTipoDocNumDoc')->with('NIF', '12345678Z')->willReturn($draft);

        $controller = new HomeControllerForTest($courses, $solicitudes, $this->sessionService('NIF', '12345678Z'));
        $response = $controller();

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(['solicitudes' => $items, 'solBorrador' => $draft], $controller->renderedData);
    }

    private function sessionService(string $tipoDoc, string $numDoc): PreinsextSessionService
    {
        $session = $this->createMock(PreinsextSessionService::class);
        $session->method('getTipodoc')->willReturn($tipoDoc);
        $session->method('getNumdoc')->willReturn($numDoc);
        return $session;
    }
}

class HomeControllerForTest extends HomeController
{
    /** @var array|null */
    public $renderedData;
    /** @var PreinsextSessionService */
    private $sessionForTest;

    public function __construct($courses, $solicitudes, PreinsextSessionService $session)
    {
        parent::__construct($courses, $solicitudes);
        $this->sessionForTest = $session;
    }

    public function getSessionService(): PreinsextSessionService
    {
        return $this->sessionForTest;
    }

    public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
    {
        $this->renderedData = $data;
        return new Response('', $status, $headers);
    }
}
