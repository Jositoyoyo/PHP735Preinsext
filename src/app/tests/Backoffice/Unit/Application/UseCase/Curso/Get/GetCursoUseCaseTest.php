<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\Get;

use Backoffice\Application\Abstractions\Persistence\Curso\CursoDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Curso\CursoDetailReadModel;
use Backoffice\Application\UseCase\Curso\Get\GetCursoUseCase;
use PHPUnit\Framework\TestCase;

class GetCursoUseCaseTest extends TestCase
{
    public function testGetCursoReturnsDetailOrNotFound(): void
    {
        $detail = new CursoDetailReadModel('10', 'ESP', 'Curso', 'Course', null, null, null, '2026', '51', null, null, null, null, null, null, 'S');
        $repository = $this->createMock(CursoDetailRepositoryInterface::class);
        $repository->expects(self::exactly(2))->method('findByCodnum')
            ->withConsecutive(['10'], ['99'])->willReturnOnConsecutiveCalls($detail, null);

        $useCase = new GetCursoUseCase($repository);

        self::assertSame($detail, $useCase->execute('10')->getData());
        self::assertSame('backoffice.cursos.messages.not_found', $useCase->execute('99')->getMessage());
    }
}
