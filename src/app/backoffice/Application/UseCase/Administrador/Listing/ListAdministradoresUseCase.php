<?php

namespace Backoffice\Application\UseCase\Administrador\Listing;

use Backoffice\Application\Abstractions\Persistence\Administrador\AdministradorListRepositoryInterface;
use Backoffice\Application\ReadModel\Administrador\AdministradorListResultReadModel;

use Base\Shared\Application\Result\Result;

class ListAdministradoresUseCase
{
    /** @var AdministradorListRepositoryInterface */
    private $admins;

    public function __construct(AdministradorListRepositoryInterface $admins)
    {
        $this->admins = $admins;
    }

    public function execute(?AdministradorListCriteria $criteria = null): Result
    {
        $criteria = $criteria ?: new AdministradorListCriteria();

        return Result::ok(new AdministradorListResultReadModel($this->admins->findAll($criteria)));
    }
}
