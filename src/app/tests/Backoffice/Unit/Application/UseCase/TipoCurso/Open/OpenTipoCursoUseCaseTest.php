<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Open;

use Backoffice\Application\UseCase\TipoCurso\Open\OpenTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Open\OpenTipoCursoUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class OpenTipoCursoUseCaseTest extends TestCase
{
    public function testOpenTipoCursoDelegatesToRepository(): void
    {
        $tipoCurso = TipoCurso::create('10', 'CUCE', 'Curso', null, null, null, 'N', '51');
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->with('10')->willReturn($tipoCurso);
        $repository->expects(self::once())->method('open')->with($tipoCurso);

        $result = (new OpenTipoCursoUseCase($repository))->execute(new OpenTipoCursoCommand('10'));

        self::assertTrue($result->isSuccess());
    }
}
