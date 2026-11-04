<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\AssignCurso;

use Backoffice\Application\UseCase\Solicitud\AssignCurso\AssignSolicitudCursoUseCase;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Entity\Solicitud\Solicitud;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use Backoffice\Infrastructure\Persistence\Mapper\Solicitud\SolicitudMapper;
use PHPUnit\Framework\TestCase;

class AssignSolicitudCursoUseCaseTest extends TestCase
{
    public function testRejectsAnEmptyCourseCodeWithoutLookup(): void
    {
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->expects(self::never())->method('findByCodnum');
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $cursos->expects(self::never())->method('findOneByCodalfAndAnyoAcademico');

        $result = (new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', '');

        self::assertSame(400, $result->getStatusCode());
        self::assertSame('app.solicitudes.form.messages.curso_code_required', $result->getMessage());
    }

    public function testReturnsNotFoundWhenSolicitudDoesNotExist(): void
    {
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->method('findByCodnum')->with('12')->willReturn(null);
        $cursos = $this->createMock(CursoRepositoryInterface::class);

        $result = (new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', 'ABC');

        self::assertSame(404, $result->getStatusCode());
    }

    public function testReturnsNotFoundWhenNoCourseMatchesTheAcademicYear(): void
    {
        $solicitudes = $this->solicitudes($this->solicitud());
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $cursos->expects(self::once())->method('findOneByCodalfAndAnyoAcademico')->with(' ABC ', '2026')->willReturn(null);

        $result = (new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', ' ABC ');

        self::assertSame('app.solicitudes.form.messages.curso_not_found', $result->getMessage());
    }

    public function testAssignsTheMatchedCourseIdentifiers(): void
    {
        $solicitudes = $this->solicitudes($this->solicitud());
        $solicitudes->expects(self::once())->method('assignCurso')->with('12', 'ABC');
        $cursos = $this->createMock(CursoRepositoryInterface::class);
        $cursos->method('findOneByCodalfAndAnyoAcademico')->willReturn($this->curso('99'));

        $result = (new AssignSolicitudCursoUseCase($solicitudes, $cursos))->execute('12', 'ABC');

        self::assertTrue($result->isSuccess());
    }

    private function solicitudes(Solicitud $solicitud): SolicitudRepositoryInterface
    {
        $repository = $this->createMock(SolicitudRepositoryInterface::class);
        $repository->method('findByCodnum')->willReturn($solicitud);
        return $repository;
    }

    private function solicitud(): Solicitud
    {
        return SolicitudMapper::mapRowToEntity((object) ['codnum' => '12', 'any_anyaca' => '2026']);
    }

    private function curso(string $codnum): Curso
    {
        return Curso::create($codnum, 'ABC', null, null, null, null, null, '2026', null, null, null, null, null, null, null);
    }
}
