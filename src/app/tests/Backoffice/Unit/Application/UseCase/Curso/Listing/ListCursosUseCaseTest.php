<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Curso\Listing;

use Backoffice\Application\Abstractions\Persistence\Curso\CursoListRepositoryInterface;
use Backoffice\Application\ReadModel\Curso\CursoListItemReadModel;
use Backoffice\Application\ReadModel\Curso\CursoListResultReadModel;
use Backoffice\Application\UseCase\Curso\Listing\CursoListCriteria;
use Backoffice\Application\UseCase\Curso\Listing\ListCursosUseCase;
use PHPUnit\Framework\TestCase;

class ListCursosUseCaseTest extends TestCase
{
    public function testListCursosReturnsReadModelResult(): void
    {
        $item = new CursoListItemReadModel('10', 'ESP', 'Curso', '51', 2, 7, '01/07/2026', '15/07/2026', 'S');
        $criteria = CursoListCriteria::fromArray([], '2026');
        $repository = $this->createMock(CursoListRepositoryInterface::class);
        $repository->expects(self::once())->method('findByCriteria')->with($criteria)->willReturn([$item]);

        $result = (new ListCursosUseCase($repository))->execute($criteria);

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(CursoListResultReadModel::class, $result->getData());
        self::assertSame([$item], $result->getData()->getItems());
    }

}
