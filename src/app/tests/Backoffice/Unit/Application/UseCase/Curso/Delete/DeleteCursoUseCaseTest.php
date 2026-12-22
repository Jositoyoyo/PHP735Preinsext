<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\Delete;

use Backoffice\Application\UseCase\Curso\Delete\DeleteCursoCommand;
use Backoffice\Application\UseCase\Curso\Delete\DeleteCursoUseCase;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudRepositoryInterface;
use PHPUnit\Framework\TestCase;

/**
 * cd src
 * ./vendor/bin/phpunit app/tests/Backoffice/Unit/Application/UseCase/Curso/Delete/DeleteCursoUseCaseTest.php
 */
class DeleteCursoUseCaseTest extends TestCase
{
    public function testDeletionIsConfirmed(): void
    {
        $curso = $this->createMock(Curso::class);
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('4')->willReturnOnConsecutiveCalls($curso, null);
        $repository->expects(self::once())->method('delete')->with($curso);
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->expects(self::once())->method('existsByCursoCodnum')->with('4')->willReturn(false);
        self::assertTrue((new DeleteCursoUseCase($repository, $solicitudes))->execute(new DeleteCursoCommand('4'))->isSuccess());
    }

    public function testReturnsDeletedCourse(): void
    {
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $curso = $this->createMock(Curso::class);
        $repository->expects(self::once())->method('findOneByCodnum')->willReturn($curso);
        $repository->expects(self::once())->method('delete')->with($curso);
        $result = (new DeleteCursoUseCase($repository, $this->createMock(SolicitudRepositoryInterface::class)))->execute(new DeleteCursoCommand('4'));
        self::assertSame($curso, $result->getData());
    }

    public function testReportsDeletionFailureWithoutExceptionDetails(): void
    {
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturn($this->createMock(Curso::class));
        $repository->method('delete')->willThrowException(new \RuntimeException('ORA-06550 PLS-00201 sensitive details'));
        $result = (new DeleteCursoUseCase($repository, $this->createMock(SolicitudRepositoryInterface::class)))->execute(new DeleteCursoCommand('4'));
        self::assertSame('backoffice.cursos.messages.delete_failed', $result->getMessage());
    }

    public function testCourseWithApplicationsIsNotDeleted(): void
    {
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturn($this->createMock(Curso::class));
        $repository->expects(self::never())->method('delete');
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->expects(self::once())->method('existsByCursoCodnum')->with('4')->willReturn(true);
        $result = (new DeleteCursoUseCase($repository, $solicitudes))->execute(new DeleteCursoCommand('4'));
        self::assertSame('backoffice.cursos.messages.has_solicitudes', $result->getMessage());
    }

    public function testFailureCheckingApplicationsDoesNotDeleteCourse(): void
    {
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->willReturn($this->createMock(Curso::class));
        $repository->expects(self::never())->method('delete');
        $solicitudes = $this->createMock(SolicitudRepositoryInterface::class);
        $solicitudes->method('existsByCursoCodnum')->willThrowException(new \RuntimeException('ORA-00942'));
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('ORA-00942');
        (new DeleteCursoUseCase($repository, $solicitudes))->execute(new DeleteCursoCommand('4'));
    }
}
