<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\Get;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDocumentoItemReadModel;
use Backoffice\Application\UseCase\Solicitud\Get\GetSolicitudGetUseCase;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Domain\Repository\Recibo\ReciboMatriculaRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudesDocumentacionRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudDetailMapper;
use PHPUnit\Framework\TestCase;

class GetSolicitudGetUseCaseTest extends TestCase
{
    public function testReturnsNotFoundWhenDetailViewDoesNotFindSolicitud(): void
    {
        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->expects(self::once())->method('findByCodnum')->with('0')->willReturn(null);
        $documentacion = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $documentacion->expects(self::never())->method('findBySolicitud');
        $receipts = $this->createMock(ReciboMatriculaRepositoryInterface::class);
        $receipts->expects(self::never())->method('hasAnyByAcademicYearCourseAndDocument');

        $result = (new GetSolicitudGetUseCase($repository, $documentacion, $receipts))->execute('0');

        self::assertFalse($result->isSuccess());
        self::assertSame('app.solicitudes.form.messages.not_found', $result->getMessage());
    }

    public function testLoadsDetailAndDocumentacion(): void
    {
        $solicitud = $this->createSolicitud();
        $documentos = [new SolicitudDocumentoItemReadModel(
            null,
            2530,
            'doc.pdf',
            'application/pdf',
            null,
            null,
            '/tmp/doc.pdf',
            '7',
            'PAS',
            null,
            null,
            'Tipo',
            null,
            'Descripcion',
            null,
            'S',
            'S',
            null,
            '1'
        )];

        $repository = $this->createMock(SolicitudDetailRepositoryInterface::class);
        $repository->expects(self::once())->method('findByCodnum')->with(2530)->willReturn($solicitud);
        $documentacion = $this->createMock(SolicitudesDocumentacionRepositoryInterface::class);
        $documentacion->expects(self::once())->method('findBySolicitud')->with(2530)->willReturn($documentos);
        $receipts = $this->createMock(ReciboMatriculaRepositoryInterface::class);
        $receipts->expects(self::once())
            ->method('hasAnyByAcademicYearCourseAndDocument')
            ->with('2026', '', '12345678Z')
            ->willReturn(true);
        $receipts->expects(self::never())->method('findByAcademicYearCourseAndDocument');

        $result = (new GetSolicitudGetUseCase($repository, $documentacion, $receipts))->execute(2530);

        self::assertTrue($result->isSuccess());
        self::assertSame($solicitud, $result->getData()->getSolicitud());
        self::assertSame($documentos, $result->getData()->getDocumentos());
        self::assertTrue($result->getData()->hasRecibos());
    }

    private function createSolicitud(): SolicitudDetailReadModel
    {
        $solicitud = SolicitudDetailMapper::mapRowToEntity((object) [
            'CODNUM' => 2530,
            'ID_ESTADO' => 'ADM',
            'any_anyaca' => '2026',
            'numdoc' => '12345678Z',
        ]);

        self::assertInstanceOf(SolicitudDetailReadModel::class, $solicitud);

        return $solicitud;
    }
}
