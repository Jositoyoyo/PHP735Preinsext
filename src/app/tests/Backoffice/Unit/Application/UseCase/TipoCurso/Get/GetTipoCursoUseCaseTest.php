<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Get;

use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoDetailRepositoryInterface;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoDetailReadModel;
use Backoffice\Application\UseCase\TipoCurso\Get\GetTipoCursoUseCase;
use PHPUnit\Framework\TestCase;

class GetTipoCursoUseCaseTest extends TestCase
{
    public function testGetTipoCursoReturnsDetailOrNotFound(): void
    {
        $detail = new TipoCursoDetailReadModel('10', 'CUCE', 'Curso', 'Course', null, null, true, '51');
        $repository = $this->createMock(TipoCursoDetailRepositoryInterface::class);
        $repository->expects(self::exactly(2))->method('findByCodnum')
            ->withConsecutive(['10'], ['99'])->willReturnOnConsecutiveCalls($detail, null);

        $useCase = new GetTipoCursoUseCase($repository);

        self::assertSame($detail, $useCase->execute('10')->getData());
        self::assertSame('backoffice.tipos_curso.messages.not_found', $useCase->execute('99')->getMessage());
    }
}
