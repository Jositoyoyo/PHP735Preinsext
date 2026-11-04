<?php

namespace Backoffice\Application\UseCase\Presupuesto\PdfPreview;

use Backoffice\Application\Abstractions\Document\PresupuestoPdfHtmlRendererInterface;
use Backoffice\Application\Abstractions\Persistence\Solicitud\SolicitudDetailRepositoryInterface;
use Backoffice\Application\ReadModel\Presupuesto\PresupuestoPdfViewData;
use Backoffice\Application\Service\Presupuesto\PresupuestoPdfViewDataFactory;
use Backoffice\Domain\Repository\Presupuesto\PresupuestoRepositoryInterface;
use Base\Shared\Application\Result\Result;

class PreviewPresupuestoPdfUseCase
{
    /** @var PresupuestoRepositoryInterface */
    private $budgets;
    /** @var SolicitudDetailRepositoryInterface */
    private $requestDetails;
    /** @var PresupuestoPdfViewDataFactory */
    private $viewDataFactory;
    /** @var PresupuestoPdfHtmlRendererInterface */
    private $htmlRenderer;

    public function __construct(
        PresupuestoRepositoryInterface $budgets,
        SolicitudDetailRepositoryInterface $requestDetails,
        PresupuestoPdfViewDataFactory $viewDataFactory,
        PresupuestoPdfHtmlRendererInterface $htmlRenderer
    ) {
        $this->budgets = $budgets;
        $this->requestDetails = $requestDetails;
        $this->viewDataFactory = $viewDataFactory;
        $this->htmlRenderer = $htmlRenderer;
    }

    public function execute(string $id): Result
    {

        if (!$budget = $this->budgets->findById($id)) 
        {
            return Result::notFound('backoffice.presupuestos.messages.not_found');
        }

        if ($budget->getLineas() === []) 
        {
            return Result::badRequest('backoffice.presupuestos.messages.issue_blocked');
        }

        if (!$requestDetail = $this->requestDetails->findByCodnum($budget->getSolicitudId())) 
        {
            return Result::badRequest('backoffice.presupuestos.messages.request_not_found');
        }

        $viewData = $this->viewDataFactory->createPreview(
            $budget,
            $requestDetail,
            new \DateTimeImmutable()
        );

        if ($viewData->isFailure()) 
        {
            return $viewData;
        }

        if (!$html = $this->htmlRenderer($viewData->getData())) 
        {
            return Result::error('backoffice.presupuestos.messages.preview_failed');
        }

        return Result::ok($html);
    }

    private function htmlRenderer(PresupuestoPdfViewData $preview): ?string
    {
        try {
            return $this->htmlRenderer->render($preview);
        } catch (\Throwable $exception) {
            return null;
        }
    }
    
}
