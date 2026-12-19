<?php

namespace Tests\Preinsext\Unit\Application\UseCase\Solicitud;

use PHPUnit\Framework\TestCase;
use Preinsext\Application\Abstractions\Repository\CursoRepositoryInterface;
use Preinsext\Application\Abstractions\Repository\TipoCursoRepositoryInterface;
use Preinsext\Application\ReadModel\CursoReadModel;
use Preinsext\Application\ReadModel\TipoCursoReadModel;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCuceActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCuceCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SolicitudCursoCuceActionUseCaseTest extends TestCase
{
    /** @dataProvider invalidCuceTypes */
    public function testRejectsUnavailableOrWrongType(string $active, string $code, string $year): void
    {
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->method('findOneByCodnum')->willReturn($this->solicitud());
        $solicitudes->expects(self::never())->method('actualizarSolicitud');
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::never())->method('findByAnyAnyacaTipoCodalf');
        $types = $this->createMock(TipoCursoRepositoryInterface::class);
        $types->method('findOneByCodNum')->willReturn(TipoCursoReadModel::create('T1', 'Tipo', null, $active, $code, $year));
        $result = (new SolicitudCursoCuceActionUseCase($solicitudes, $courses, $this->createMock(ValidatorInterface::class), $types))
            ->handle($this->command('S1', 'C1', '', '', ''));
        self::assertSame('common.tipo_curso_no_encontrado', $result->getMessage());
    }

    public function invalidCuceTypes(): array { return [['N', '51', '2026'], ['S', '48', '2026'], ['S', '51', '2025']]; }

    public function testRejectsMissingSolicitudAndEmptySelectionWithoutValidationOrPersistence(): void
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturnOnConsecutiveCalls(null, $this->solicitud());
        $repository->expects(self::never())->method('actualizarSolicitud');
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::never())->method('findOneByCodnum');
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::never())->method('validate');
        $useCase = new SolicitudCursoCuceActionUseCase($repository, $courses, $validator, $this->tipos());

        $missing = $useCase->handle($this->command('S1', '', '', '', ''));
        $emptySelection = $useCase->handle($this->command('S1', '', '', '', ''));

        self::assertSame('common.solicitud_not_found', $missing->getMessage());
        self::assertSame('common.datos_no_validos', $emptySelection->getMessage());
    }

    public function testSelectsCourseAndPersistsCourseData(): void
    {
        $solicitud = $this->solicitud();
        $solicitud->setOtraFechaCurso('2030-07-01', '2030-07-15');
        $solicitud->setAlojamiento('S', 'FAMILIA', '2030-07-01', '2030-07-15', 'S', null);
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('S1')->willReturn($solicitud);
        $repository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::once())
            ->method('findByAnyAnyacaTipoCodalf')
            ->with('2026', '51')
            ->willReturn([$this->curso()]);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::never())->method('validate');

        $result = (new SolicitudCursoCuceActionUseCase($repository, $courses, $validator, $this->tipos()))->handle(
            $this->command('S1', 'C1', '', '', '')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame('C1', $solicitud->getCursoCodnum());
        self::assertSame('ALF1', $solicitud->getCursoCodalf());
        self::assertNull($solicitud->getOtraFecha());
        self::assertNull($solicitud->getAlojCheck());
    }

    public function testSavesValidAlternativeDates(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('S1')->willReturn($solicitud);
        $repository->expects(self::once())->method('actualizarSolicitud')->with($solicitud);
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::never())->method('findOneByCodnum');
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList());

        $result = (new SolicitudCursoCuceActionUseCase($repository, $courses, $validator, $this->tipos()))->handle(
            $this->command('S1', '', 'S', '2030-07-01', '2030-07-15')
        );

        self::assertTrue($result->isSuccess());
        self::assertSame('S', $solicitud->getOtraFecha());
        self::assertSame('2030-07-01', $solicitud->getOtraFini()->format('Y-m-d'));
        self::assertSame('2030-07-15', $solicitud->getOtraFfin()->format('Y-m-d'));
    }

    public function testRejectsUnknownCourseAndInvalidAlternativeDatesWithoutPersistence(): void
    {
        $solicitud = $this->solicitud();
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('S1')->willReturn($solicitud);
        $repository->expects(self::never())->method('actualizarSolicitud');
        $courses = $this->createMock(CursoRepositoryInterface::class);
        $courses->expects(self::once())->method('findByAnyAnyacaTipoCodalf')->with('2026', '51')->willReturn([]);
        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects(self::once())->method('validate')->willReturn(new ConstraintViolationList([
            new ConstraintViolation('otra_fini.invalid', null, [], null, 'otra_fini', null),
        ]));
        $useCase = new SolicitudCursoCuceActionUseCase($repository, $courses, $validator, $this->tipos());

        $unknownCourse = $useCase->handle($this->command('S1', 'C1', '', '', ''));
        $invalidDates = $useCase->handle($this->command('S1', '', 'S', '2030-07-01', '2030-07-15'));

        self::assertSame('common.curso_no_encontrado', $unknownCourse->getMessage());
        self::assertSame('common.datos_no_validos', $invalidDates->getMessage());
        self::assertSame('otra_fini.invalid', $invalidDates->getData('errores')['otra_fini']);
    }

    private function solicitud(): Solicitud
    {
        $solicitud = Solicitud::nuevaSolicitud('NIF', '12345678Z', '2026', 'es', 'REF-OLD');
        $solicitud->setTipoCodnum('T1');
        return $solicitud;
    }

    private function tipos(): TipoCursoRepositoryInterface
    {
        $tipos = $this->createMock(TipoCursoRepositoryInterface::class);
        $tipos->method('findOneByCodNum')->willReturn(TipoCursoReadModel::create('T1', 'CUCE', null, 'S', '51', '2026'));
        return $tipos;
    }

    private function curso(): CursoReadModel
    {
        return CursoReadModel::create('C1', 'ALF1', 'Curso CUCE', null, null, '2026', '51', null, null, null, null, null, null, null);
    }

    private function command(string $solicitudId, string $cursoId, string $otraFecha, string $desde, string $hasta): SolicitudCursoCuceCommand
    {
        return new SolicitudCursoCuceCommand($solicitudId, $cursoId, $otraFecha, $desde, $hasta);
    }
}
