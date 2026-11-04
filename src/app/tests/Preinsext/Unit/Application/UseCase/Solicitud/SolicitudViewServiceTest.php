<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\SolicitudDetailRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Application\ReadModel\SolicitudReadModel;
use Preinsext\Application\Service\Curso\CursosCucePorMesGrouper;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\DocumentacionRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudesDocumentacionRepositoryInterface;

class SolicitudViewServiceTest extends TestCase
{
    public function testReadsDraftAndDetailThroughCurrentRepositories(): void
    {
        $draft = $this->createMock(Solicitud::class);
        $detail = $this->createMock(SolicitudReadModel::class);
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->expects(self::once())->method('findOneBorradorByCodnum')->with('100')->willReturn($draft);
        $details = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $details->expects(self::once())->method('findOneByCodnum')->with('100')->willReturn($detail);

        $service = $this->service($solicitudes, $details);

        self::assertSame($draft, $service->getSolicitudBorrador('100'));
        self::assertSame($detail, $service->getSolicitudDetalle('100'));
    }

    public function testLoadsAndGroupsCurrentCourseReadModels(): void
    {
        $course = CursoReadModel::create('5', 'CUR5', 'Curso 5', null, null, '2026', '51', null, null, null, null, 6, 2026, null);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::once())->method('findByAnyAnyacaTipoCodalf')->with('2026', '51')->willReturn([$course]);

        $service = $this->service(null, null, $courses);
        $loaded = $service->getcursosCuce('2026');
        $grouped = $service->getCursosPorMes($loaded);

        self::assertSame([$course], $loaded);
        self::assertSame([$course], $grouped[6]['cursos']);
        self::assertSame('app.solicitud.curso.junio', $grouped[6]['translationKey']);
    }

    private function service(
        ?SolicitudRepositoryInterface $solicitudes = null,
        ?SolicitudDetailRepositoryInterface $details = null,
        ?CursoRepositoryInterface $courses = null
    ): SolicitudViewService {
        return new SolicitudViewService(
            $solicitudes ?? $this->createMock(SolicitudRepositoryInterface::class),
            $details ?? $this->createMock(SolicitudDetailRepositoryInterface::class),
            $this->createMock(SolicitudesDocumentacionRepositoryInterface::class),
            $this->createMock(TipoCursoRepositoryInterface::class),
            $courses ?? $this->createMock(CursoRepositoryInterface::class),
            new CursosCucePorMesGrouper()
        );
    }
}
