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

    /** @dataProvider invalidFilters */
    public function testInvalidFiltersDoNotReachRepository(array $filters): void
    {
        $criteria = CursoListCriteria::fromArray($filters, '2026-27');
        self::assertNotEmpty($criteria->getErrors());
        $repository = $this->createMock(CursoListRepositoryInterface::class);
        $repository->expects(self::never())->method('findByCriteria');
        self::assertSame([], (new ListCursosUseCase($repository))->execute($criteria)->getData()->getItems());
    }

    public function invalidFilters(): array
    {
        return [
            [['fecha_inicio' => '2026-02-30']],
            [['fecha_inicio' => '2026-05-01', 'fecha_fin' => '2026-04-30']],
            [['semanas' => ['2']]], [['mes' => 'abc']], [['estado' => 'X']], [['tipo_curso' => ['48']]], [['tipo_curso' => 'invalid']],
        ];
    }
}
