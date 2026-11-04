<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Close;

use Backoffice\Application\UseCase\TipoCurso\Close\CloseTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Close\CloseTipoCursoUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class CloseTipoCursoUseCaseTest extends TestCase
{
    public function testCloseTipoCursoDelegatesToRepository(): void
    {
        $tipoCurso = TipoCurso::create('10', 'CUCE', 'Curso', null, null, null, 'S', '51');
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->with('10')->willReturn($tipoCurso);
        $repository->expects(self::once())->method('close')->with($tipoCurso);

        $result = (new CloseTipoCursoUseCase($repository))->execute(new CloseTipoCursoCommand('10'));

        self::assertTrue($result->isSuccess());
    }
}
