<?php

namespace Backoffice\Application\Service\Recibo;

use Backoffice\Application\ReadModel\Recibo\ReciboListReadModel;
use Backoffice\Application\UseCase\Recibo\Listing\ReciboListUseCase;
use Base\Shared\Application\Result\Result;

class ReciboList
{
    /** @var ReciboListUseCase */
    private $useCase;

    public function __construct(ReciboListUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function execute(ReciboListReadModel $readModel): Result
    {
        $result = $this->useCase->execute((string) $readModel->getSolicitudId());
        if ($result->isFailure()) {
            return $result;
        }

        return Result::ok($result->getData('recibos'));
    }
}
