<?php

namespace Tests\Backoffice\Unit\Application\UseCase\Administrador\Listing;

use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorListRepositoryInterface;
use Backoffice\Application\ReadModel\Administrador\AdministradorListItemReadModel;
use Backoffice\Application\ReadModel\Administrador\AdministradorListResultReadModel;
use Backoffice\Application\UseCase\Administrador\Listing\AdministradorListCriteria;
use Backoffice\Application\UseCase\Administrador\Listing\ListAdministradoresUseCase;
use PHPUnit\Framework\TestCase;

class ListAdministradoresUseCaseTest extends TestCase
{
    public function testListAdminsReturnsReadModelResult(): void
    {
        $item = new AdministradorListItemReadModel(1, 'Admin', 'admin@uimp.es', new \DateTimeImmutable(), true, true);
        $repository = $this->createMock(AdministradorListRepositoryInterface::class);
        $repository->expects(self::once())->method('findAll')->with(self::isInstanceOf(AdministradorListCriteria::class))->willReturn([$item]);

        $result = (new ListAdministradoresUseCase($repository))->execute();

        self::assertTrue($result->isSuccess());
        self::assertInstanceOf(AdministradorListResultReadModel::class, $result->getData());
        self::assertSame([$item], $result->getData()->getItems());
    }
}
