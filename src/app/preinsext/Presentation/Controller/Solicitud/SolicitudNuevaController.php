<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\Abstractions\PeriodoAcademico\IPeriodoAcademicoAvailabilityService;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaCommand;

class SolicitudNuevaController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudNuevaActionUseCase */
    private $handler;
    /** @var IPeriodoAcademicoAvailabilityService */
    private $periodos;

    public function __construct(SolicitudNuevaActionUseCase $handler, IPeriodoAcademicoAvailabilityService $periodos)
    {
        $this->handler = $handler;
        $this->periodos = $periodos;
    }

    public function __invoke() :Response
    {

        $periodo = $this->periodos->findAvailablePeriod();
        if ($periodo === null) {
            $this->flashBag('warning', 'common.warning.wizard_closed_no_open_periods');
            return $this->redirect('preinsext.home');
        }

        $session = $this->getSessionService();
        $result = $this->handler->handle(
            new SolicitudNuevaCommand(
                $session->getTipoDoc(),
                $session->getNumDoc(),
                $periodo->getAnyoAcademico(),
                $session->getIdioma()
            )
        );

        if ($result->getStatusCode() === ResultCode::INVALID)
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('preinsext.index');
        }

        $session->setSolCodnum($result->getData());
        return $this->redirect('preinsext.solicitud.tipo-curso');

    }
}
