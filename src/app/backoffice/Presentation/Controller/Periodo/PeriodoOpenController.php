<?php

namespace Backoffice\Presentation\Controller\Periodo;

use Backoffice\Application\UseCase\Periodo\Open\OpenPeriodoCommand;
use Backoffice\Application\UseCase\Periodo\Open\OpenPeriodoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PeriodoOpenController extends BaseController
{
    /** @var OpenPeriodoUseCase */
    private $openPeriodoUseCase;

    public function __construct(OpenPeriodoUseCase $openPeriodoUseCase)
    {
        $this->openPeriodoUseCase = $openPeriodoUseCase;
    }

    public function __invoke(Request $request): Response
    {
        $codnum = trim((string) $request->attributes->get('codnum', ''));
        if ($codnum <= 0) {
            $this->flashBag('danger', 'backoffice.periodos.messages.not_found');
            return $this->redirect('backoffice/periodos');
        }

        $result = $this->openPeriodoUseCase->execute(new OpenPeriodoCommand($codnum));
        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', 'backoffice.periodos.messages.opened');
        } else {
            $this->flashBag('danger', $result->getMessage());
        }

        return $this->redirect('backoffice/periodos');
    }
}
