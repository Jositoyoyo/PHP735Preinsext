<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudCursoCefeActionUseCaseTest extends TestCase
{
    public function testRejectsMissingSolicitudTypeAndCourse(): void
    {
        $withoutType = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-OLD');
        $withType = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-OLD');
        $withType->setTipoCodnum('T1');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturnOnConsecutiveCalls(null, $withoutType, $withType);
        $repository->expects(self::never())->method('actualizarSolicitud');
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::once())->method('findOneByCodnum')->with('C1')->willReturn(null);
        $useCase = new SolicitudCursoCefeActionUseCase($repository, $courses);

        self::assertSame(
            'common.solicitud_not_found',
            $useCase->handle(new SolicitudCursoCefeCommand('S1', 'C1'))->getMessage()
        );
        self::assertSame(
            'common.tipo_curso_no_seleccionado',
            $useCase->handle(new SolicitudCursoCefeCommand('S1', 'C1'))->getMessage()
        );
        self::assertSame(
            'common.curso_not_found',
            $useCase->handle(new SolicitudCursoCefeCommand('S1', 'C1'))->getMessage()
        );
    }

    public function testSelectsCefeCourseAndResetsDependentSelections(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-OLD');
        $solicitud->setTipoCodnum('T1');
        $solicitud->setOtraFechaCurso('2030-07-01', '2030-07-15');
        $solicitud->setAlojamiento('S', 'FAMILIA', '2030-07-01', '2030-07-15', 'S', null);
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('S1')->willReturn($solicitud);
        $repository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::once())
            ->method('findOneByCodnum')
            ->with('C1')
            ->willReturn(CursoReadModel::create('C1', 'CEFE1', 'Curso CEFE', null, null, '2026', 'T1', null, null, null, null, null, null, null));

        $result = (new SolicitudCursoCefeActionUseCase($repository, $courses))->handle(
            new SolicitudCursoCefeCommand('S1', 'C1')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame('C1', $solicitud->getCursoCodnum());
        self::assertNull($solicitud->getOtraFecha());
        self::assertNull($solicitud->getOtraFini());
        self::assertNull($solicitud->getAlojCheck());
        self::assertNull($solicitud->getAlojTipo());
    }
}
