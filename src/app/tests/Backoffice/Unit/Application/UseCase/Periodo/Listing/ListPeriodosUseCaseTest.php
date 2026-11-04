<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Periodo\Listing;

use Backoffice\Application\Abstractions\Persistence\Periodo\PeriodoListRepositoryInterface;
use Backoffice\Application\ReadModel\Periodo\PeriodoListItemReadModel;
use Backoffice\Application\ReadModel\Periodo\PeriodoListResultReadModel;
use Backoffice\Application\UseCase\Periodo\Listing\ListPeriodosUseCase;
use PHPUnit\Framework\TestCase;

class ListPeriodosUseCaseTest extends TestCase
{
    public function testListPeriodosReturnsReadModelResult(): void
    {
        $item = new PeriodoListItemReadModel(
            5, 'Periodo 2026', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-31'), '2026', true
        );
        $repository = $this->createMock(PeriodoListRepositoryInterface::class);
        $repository->expects(self::once())->method('findAll')->willReturn([$item]);

        $result = (new ListPeriodosUseCase($repository))->execute();

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(PeriodoListResultReadModel::class, $result->getData());
        self::assertSame([$item], $result->getData()->getItems());
    }
}
