<?php

namespace Backoffice\Presentation\Controller\Periodo;

use Backoffice\Application\UseCase\Periodo\Close\ClosePeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Close\ClosePeriodoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PeriodoCloseController extends BaseController
{
    /** @var ClosePeriodoUseCase */
    private $closePeriodoUseCase;

    public function __construct(ClosePeriodoUseCase $closePeriodoUseCase)
    {
        $this->closePeriodoUseCase = $closePeriodoUseCase;
    }

    public function __invoke(Request $request): Response
    {
        $codnum = trim((string) $request->attributes->get('codnum', ''));
        if ($codnum <= 0) {
            $this->flashBag('danger', 'backoffice.periodos.messages.not_found');
            return $this->redirect('backoffice/periodos');
        }

        $result = $this->closePeriodoUseCase->execute(new ClosePeriodoCommand($codnum));
        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', 'backoffice.periodos.messages.closed');
        } else {
            $this->flashBag('danger', $result->getMessage());
        }

        return $this->redirect('backoffice/periodos');
    }
}
