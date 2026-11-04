<?php

namespace Backoffice\Application\UseCase\Presupuesto\DocumentDownload;

use Backoffice\Application\Abstractions\Document\PresupuestoPdfGeneratorInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Base\Shared\Application\Result\Result;

class DownloadPresupuestoDocumentUseCase
{

    /** @var PresupuestoRepositoryInterface */
    private $budgets;
    /** @var SolicitudDetailRepositoryInterface */
    private $requestDetails;
    /** @var PresupuestoPdfViewDataFactory */
    private $viewDataFactory;
    /** @var PresupuestoPdfGeneratorInterface */
    private $generator;

    public function __construct(
        PresupuestoRepositoryInterface $budgets,
        SolicitudDetailRepositoryInterface $requestDetails,
        PresupuestoPdfViewDataFactory $viewDataFactory,
        PresupuestoPdfGeneratorInterface $generator
    )
    {
        $this->budgets = $budgets;
        $this->requestDetails = $requestDetails;
        $this->viewDataFactory = $viewDataFactory;
        $this->generator = $generator;
    }

    public function execute(string $id): Result
    {
        
        if (!$budget = $this->budgets->findById($id))
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }

        if (!$requestDetail = $this->requestDetails->findByCodnum($budget->getSolicitudId()))
        {
            return Result::badRequest('backoffice.presupuestos.messages.request_not_found');
        }

        $viewData = $this->viewDataFactory->create($budget, $requestDetail);
        if ($viewData->isFailure()) 
        {
            return $viewData;
        }

        return $this->generatePDF($viewData->getData());

    }

    private function generatePDF(PresupuestoPdfViewData $viewData): Result
    {
        try {
            return Result::ok($this->generator->generate($viewData));
        } catch (\Throwable $exception) {
            return Result::error('backoffice.presupuestos.messages.document_unavailable');
        }
    }
}
