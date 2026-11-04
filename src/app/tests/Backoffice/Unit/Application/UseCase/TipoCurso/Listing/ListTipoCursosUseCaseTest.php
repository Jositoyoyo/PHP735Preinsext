<?php

namespace Tests\Backoffice\Unit\Application\UseCase\TipoCurso\Listing;

use Backoffice\Application\Abstractions\Persistence\TipoCurso\TipoCursoListRepositoryInterface;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoListItemReadModel;
use Backoffice\Application\ReadModel\TipoCurso\TipoCursoListResultReadModel;
use Backoffice\Application\UseCase\TipoCurso\Listing\ListTipoCursosUseCase;
use Backoffice\Application\UseCase\TipoCurso\Listing\TipoCursoListCriteria;
use PHPUnit\Framework\TestCase;

class ListTipoCursosUseCaseTest extends TestCase
{
    public function testListTipoCursosReturnsReadModelResult(): void
    {
        $item = new TipoCursoListItemReadModel('10', 'CUCE', 'Curso', 'Course', null, null, true, '51');
        $repository = $this->createMock(TipoCursoListRepositoryInterface::class);
        $repository->expects(self::once())->method('findAll')->with(self::isInstanceOf(TipoCursoListCriteria::class))->willReturn([$item]);

        $result = (new ListTipoCursosUseCase($repository))->execute();

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(TipoCursoListResultReadModel::class, $result->getData());
        self::assertSame([$item], $result->getData()->getItems());
    }
}
