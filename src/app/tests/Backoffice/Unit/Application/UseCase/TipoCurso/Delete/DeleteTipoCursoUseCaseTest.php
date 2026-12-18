<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Delete;

use Backoffice\Application\UseCase\TipoCurso\Delete\DeleteTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Delete\DeleteTipoCursoUseCase;
use Backoffice\Domain\Entity\TipoCurso\TipoCurso;
use Backoffice\Domain\Repository\TipoCurso\TipoCursoRepositoryInterface;
use PHPUnit\Framework\TestCase;

class DeleteTipoCursoUseCaseTest extends TestCase
{
    public function testDeletesExistingTypeAndChecksItDisappeared(): void
    {
        $tipo = TipoCurso::create('3', 'CDFD', 'Curso', null, null, null, 'N', '54');
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->expects(self::exactly(2))->method('findOneByCodNum')->with('3')->willReturnOnConsecutiveCalls($tipo, null);
        $repository->expects(self::once())->method('delete')->with($tipo);
        $repository->expects(self::never())->method('close');
        $result = (new DeleteTipoCursoUseCase($repository))->execute(new DeleteTipoCursoCommand('3'));
        self::assertTrue($result->isSuccess());
    }

    public function testReportsFailureIfTypeRemains(): void
    {
        $tipo = TipoCurso::create('3', 'CDFD', 'Curso', null, null, null, 'N', '54');
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn($tipo);
        $result = (new DeleteTipoCursoUseCase($repository))->execute(new DeleteTipoCursoCommand('3'));
        self::assertSame('backoffice.tipos_curso.messages.delete_failed', $result->getMessage());
        self::assertTrue($result->isFailure());
    }

    public function testReportsFailureWhenDatabaseRejectsDeletion(): void
    {
        $tipo = TipoCurso::create('3', 'CDFD', 'Curso', null, null, null, 'N', '54');
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn($tipo);
        $repository->method('delete')->willThrowException(new \RuntimeException('ORA-02292'));
        $result = (new DeleteTipoCursoUseCase($repository))->execute(new DeleteTipoCursoCommand('3'));
        self::assertSame('backoffice.tipos_curso.messages.delete_failed', $result->getMessage());
        self::assertTrue($result->isFailure());
    }

    public function testMissingTypeIsNotDeleted(): void
    {
        $repository = $this->createMock(TipoCursoRepositoryInterface::class);
        $repository->method('findOneByCodNum')->willReturn(null);
        $repository->expects(self::never())->method('delete');
        $result = (new DeleteTipoCursoUseCase($repository))->execute(new DeleteTipoCursoCommand('3'));
        self::assertSame('backoffice.tipos_curso.messages.not_found', $result->getMessage());
    }
}
