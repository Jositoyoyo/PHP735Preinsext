<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Application\ReadModel\TipoCursoReadModel;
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
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->willReturn(TipoCursoReadModel::create('T1', 'Tipo', '', 'S', '48', '2026'));
        $courses->expects(self::once())->method('findByAnyAnyacaTipoCodalf')->willReturn([]);
        $useCase = new SolicitudCursoCefeActionUseCase($repository, $courses, $types);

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
            ->method('findByAnyAnyacaTipoCodalf')
            ->with($solicitud->getAnyAnyaca(), '48')
            ->willReturn([CursoReadModel::create('C1', 'CEFE1', 'Curso CEFE', null, null, $solicitud->getAnyAnyaca(), '48', null, null, null, null, null, null, null)]);
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->with('T1')->willReturn(TipoCursoReadModel::create('T1', 'Tipo', '', 'S', '48', '2026'));

        $result = (new SolicitudCursoCefeActionUseCase($repository, $courses, $types))->handle(
            new SolicitudCursoCefeCommand('S1', 'C1')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame('C1', $solicitud->getCursoCodnum());
        self::assertSame('CEFE1', $solicitud->getCursoCodalf());
        self::assertNull($solicitud->getOtraFecha());
        self::assertNull($solicitud->getOtraFini());
        self::assertNull($solicitud->getAlojCheck());
        self::assertNull($solicitud->getAlojTipo());
    }

    public function testRejectsCourseOutsideActiveListWithoutChangingSolicitud(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026-27', 'es');
        $solicitud->setTipoCodnum('2');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturn($solicitud);
        $repository->expects(self::never())->method('actualizarSolicitud');
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->willReturn(TipoCursoReadModel::create('2', 'Tipo', '', 'S', '48', '2026-27'));
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::once())->method('findByAnyAnyacaTipoCodalf')->with('2026-27', '48')->willReturn([]);

        $result = (new SolicitudCursoCefeActionUseCase($repository, $courses, $types))->handle(new SolicitudCursoCefeCommand('S1', 'unavailable'));
        self::assertTrue($result->isFailure());
        self::assertNull($solicitud->getCursoCodnum());
    }
}
