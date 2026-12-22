<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\AssignCurso;

use Backoffice\Application\UseCase\Solicitud\AssignCurso\AssignSolicitudCursoUseCase;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudMapper;
use PHPUnit\Framework\TestCase;

class AssignSolicitudCursoUseCaseTest extends TestCase
{
    public function testRejectsMissingOrInvalidIdentifierWithoutLookup(): void
    {
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->expects(self::never())->method('findByCodnum');
        $case = new AssignSolicitudCursoUseCase($solicitudes, $this->createMock(CursoRepositoryInterface::class));
        self::assertSame(400, $case->execute('12', null)->getStatusCode());
        self::assertSame(400, $case->execute('12', 'abc')->getStatusCode());
    }

    public function testEmptyIdentifierClearsCourseWithoutCourseLookup(): void
    {
        $solicitudes = $this->solicitudes();
        $solicitudes->expects(self::once())->method('assignCurso')->with('12', null);
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $cursos->expects(self::never())->method('findOneByCodnum');
        self::assertTrue((new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', '')->isSuccess());
    }

    public function testCannotClearCourseForMissingSolicitud(): void
    {
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->expects(self::never())->method('assignCurso');
        self::assertSame(404, (new AssignSolicitudCursoUseCase($solicitudes, $this->createMock(CursoRepositoryInterface::class)))->execute('12', '')->getStatusCode());
    }

    public function testReportsFailureWhenClearingCourseFails(): void
    {
        $solicitudes = $this->solicitudes();
        $solicitudes->expects(self::once())->method('assignCurso')->with('12', null)->willThrowException(new \RuntimeException());
        self::assertSame(500, (new AssignSolicitudCursoUseCase($solicitudes, $this->createMock(CursoRepositoryInterface::class)))->execute('12', '')->getStatusCode());
    }

    public function testRejectsMissingSolicitudAndCourse(): void
    {
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $case = new AssignSolicitudCursoUseCase($solicitudes, $cursos);
        self::assertSame(404, $case->execute('12', '99')->getStatusCode());
        $solicitudes = $this->solicitudes();
        $solicitudes->expects(self::never())->method('assignCurso');
        self::assertSame(404, (new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', '99')->getStatusCode());
    }

    /** @dataProvider invalidCourses */
    public function testRejectsIneligibleCourse(string $year, string $type, string $active): void
    {
        $solicitudes = $this->solicitudes();
        $solicitudes->expects(self::never())->method('assignCurso');
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $cursos->method('findOneByCodnum')->with('99')->willReturn($this->course($year, $type, $active));
        self::assertSame(422, (new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', '99')->getStatusCode());
    }

    public function invalidCourses(): array
    {
        return [['2026-27', '7', 'N'], ['2025-26', '7', 'S'], ['2026-27', '8', 'S']];
    }

    public function testSavesSelectedCodnum(): void
    {
        $solicitudes = $this->solicitudes();
        $solicitudes->expects(self::once())->method('assignCurso')->with('12', '99');
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $cursos->method('findOneByCodnum')->with('99')->willReturn($this->course('2026-27', '7', 'S'));
        self::assertTrue((new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', ' 99 ')->isSuccess());
    }

    /** @dataProvider missingContext */
    public function testRejectsAssignmentWhenSolicitudHasNoYearOrType(?string $year, ?string $type): void
    {
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->method('findByCodnum')->willReturn(SolicitudMapper::mapRowToEntity((object) ['codnum' => '12', 'any_anyaca' => $year, 'tipo_codnum' => $type]));
        $solicitudes->expects(self::never())->method('assignCurso');
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $cursos->method('findOneByCodnum')->willReturn($this->course('2026-27', '7', 'S'));
        self::assertSame(422, (new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', '99')->getStatusCode());
    }

    public function missingContext(): array { return [[null, '7'], ['2026-27', null]]; }

    public function testListsOnlyForKnownYearAndType(): void
    {
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $course = $this->course('2026-27', '7', 'S');
        $cursos->expects(self::once())->method('findActiveByAnyoAndTipo')->with('2026-27', '7')->willReturn([$course]);
        $case = new AssignSolicitudCursoUseCase($this->createMock(SolicitudRepositoryInterface::class), $cursos);
        self::assertSame([], $case->availableCourses(null, '7'));
        self::assertSame([], $case->availableCourses('2026-27', null));
        self::assertSame([$course], $case->availableCourses('2026-27', '7'));
    }

    private function solicitudes(): SolicitudRepositoryInterface
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findByCodnum')->willReturn(SolicitudMapper::mapRowToEntity((object) ['codnum' => '12', 'any_anyaca' => '2026-27', 'tipo_codnum' => '7']));
        return $repository;
    }

    private function course(string $year, string $type, string $active): Curso
    {
        return Curso::create('99', 'ABC', 'Curso', null, null, null, null, $year, '48', null, null, null, null, null, null, $active, null, null, null, null, $type);
    }
}
