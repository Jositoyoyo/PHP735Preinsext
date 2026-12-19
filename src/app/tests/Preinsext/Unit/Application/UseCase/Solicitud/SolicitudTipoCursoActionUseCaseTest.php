<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Application\ReadModel\TipoCursoReadModel;
use Preinsext\Application\UseCase\Solicitud\TipoCurso\SolicitudTipoCursoActionUseCase;
use Preinsext\Application\UseCase\Solicitud\TipoCurso\SolicitudTipoCursoCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class SolicitudTipoCursoActionUseCaseTest extends TestCase
{
    /** @dataProvider invalidTypes */
    public function testRejectsInactiveAndOtherYearType(string $active, string $year): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturn($solicitud);
        $repository->expects(self::never())->method('actualizarSolicitud');
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->willReturn(TipoCursoReadModel::create('T1', 'Tipo', null, $active, '51', $year));
        $result = (new SolicitudTipoCursoActionUseCase($repository, $types))->handle(new SolicitudTipoCursoCommand('S1', 'T1'));
        self::assertSame('common.tipo_curso_no_encontrado', $result->getMessage());
    }

    public function invalidTypes(): array { return [['N', '2026'], ['S', '2025']]; }

    public function testRejectsUnknownSolicitudAndTipoCurso(): void
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-OLD');
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturnOnConsecutiveCalls(null, $solicitud);
        $repository->expects(self::never())->method('actualizarSolicitud');
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->expects(self::once())->method('findOneByCodNum')->with('T1')->willReturn(null);

        $useCase = new SolicitudTipoCursoActionUseCase($repository, $tipos);
        $missingSolicitud = $useCase->handle(new SolicitudTipoCursoCommand('S1', 'T1'));
        $missingTipoCurso = $useCase->handle(new SolicitudTipoCursoCommand('S1', 'T1'));

        self::assertFalse($missingSolicitud->isSuccess());
        self::assertSame('common.solicitud_no_encontrada', $missingSolicitud->getMessage());
        self::assertFalse($missingTipoCurso->isSuccess());
        self::assertSame('common.tipo_curso_no_encontrado', $missingTipoCurso->getMessage());
    }

    public function testSetsTipoCursoAndResetsDependentSelections(): void
    {
        $solicitud = $this->solicitudWithDependentSelections();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('S1')->willReturn($solicitud);
        $repository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->expects(self::once())
            ->method('findOneByCodNum')
            ->with('T1')
            ->willReturn(TipoCursoReadModel::create('T1', 'Cursos', null, 'S', '51', '2026'));

        $result = (new SolicitudTipoCursoActionUseCase($repository, $tipos))->handle(
            new SolicitudTipoCursoCommand('S1', 'T1')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame($solicitud, $result->getData());
        self::assertSame('T1', $solicitud->getTipoCodnum());
        self::assertNull($solicitud->getCursoCodnum());
        self::assertNull($solicitud->getCursoCodalf());
        self::assertNull($solicitud->getOtraFecha());
        self::assertNull($solicitud->getOtraFini());
        self::assertNull($solicitud->getAlojCheck());
        self::assertNull($solicitud->getAlojTipo());
    }

    private function solicitudWithDependentSelections(): Solicitud
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-OLD');
        $solicitud->setCursoCodnum('C-OLD');
        $solicitud->setCursoCodalf('OLD');
        $solicitud->setOtraFechaCurso('2030-07-01', '2030-07-15');
        $solicitud->setAlojamiento('S', 'FAMILIA', '2030-07-01', '2030-07-15', 'S', null);

        return $solicitud;
    }
}
