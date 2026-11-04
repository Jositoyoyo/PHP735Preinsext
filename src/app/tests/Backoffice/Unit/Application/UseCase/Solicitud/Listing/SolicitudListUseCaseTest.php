<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Solicitud\Listing;

use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;
use Backoffice\Application\UseCase\Solicitud\Listing\SolicitudListUseCase;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudListRepositoryInterface;
use Backoffice\Application\ReadModel\Solicitud\SolicitudListViewDataReadModel;
use PHPUnit\Framework\TestCase;

class SolicitudListUseCaseTest extends TestCase
{
    public function testUsesSolicitudesCursosRepositoryAndCountForListTotal(): void
    {
        $filter = SolicitudListCriteria::fromArray([], '2026');
        $rows = [(object) ['codnum' => 1], (object) ['codnum' => 2]];

        $repository = $this->createMock(SolicitudListRepositoryInterface::class);
        $repository->expects(self::once())->method('findByFilter')->with($filter)->willReturn($rows);
        $repository->expects(self::once())->method('countByFilter')->with($filter)->willReturn(12);

        $result = (new SolicitudListUseCase($repository))->execute($filter);

        /** @var SolicitudListViewDataReadModel $viewData */
        $viewData = $result->getData();

        self::assertSame($rows, $viewData->getSolicitudes());
        self::assertSame(12, $viewData->getTotal());
    }
}
