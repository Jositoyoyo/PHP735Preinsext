<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\ToggleActive;

use Backoffice\Application\UseCase\Curso\ToggleActive\ToggleActiveCursoCommand;
use Backoffice\Application\UseCase\Curso\ToggleActive\ToggleActiveCursoUseCase;
use Backoffice\Domain\Entity\Curso\Curso;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class ToggleActiveCursoUseCaseTest extends TestCase
{
    public function testActivateReturnsNotFoundWhenCursoDoesNotExist(): void
    {
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('10')->willReturn(null);
        $repository->expects(self::never())->method('activate');

        $result = (new ToggleActiveCursoUseCase($repository))->execute(new ToggleActiveCursoCommand('10', 'activar'));

        self::assertFalse($result->isSuccess());
        self::assertSame('backoffice.cursos.messages.not_found', $result->getMessage());
    }

    public function testActivateDelegatesToRepository(): void
    {
        $curso = $this->curso('N');
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('10')->willReturn($curso);
        $repository->expects(self::once())->method('activate')->with($curso);

        $result = (new ToggleActiveCursoUseCase($repository))->execute(new ToggleActiveCursoCommand('10', 'activar'));

        self::assertTrue($result->isSuccess());
        self::assertSame($curso, $result->getData());
    }

    public function testDeactivateDelegatesToRepository(): void
    {
        $curso = $this->curso('S');
        $repository = $this->createMock(CursoRepositoryInterface::class);
        $repository->method('findOneByCodnum')->with('10')->willReturn($curso);
        $repository->expects(self::once())->method('deactivate')->with($curso);

        $result = (new ToggleActiveCursoUseCase($repository))->execute(new ToggleActiveCursoCommand('10', 'desactivar'));

        self::assertTrue($result->isSuccess());
        self::assertSame($curso, $result->getData());
    }

    private function curso(string $activo): Curso
    {
        return Curso::create(
            '10',
            'ESP',
            'Curso',
            'Course',
            null,
            null,
            null,
            '2026',
            '51',
            null,
            null,
            null,
            null,
            null,
            null,
            $activo
        );
    }
}
