<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Nueva\SolicitudNuevaCommand;

class SolicitudNuevaController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudNuevaActionUseCase */
    private $handler;

    public function __construct(SolicitudNuevaActionUseCase $handler)
    {
        $this->handler = $handler;
    }

    public function __invoke() :Response
    {

        $session = $this->getSessionService();
        $result = $this->handler->handle(
            new SolicitudNuevaCommand(
                $session->getTipoDoc(),
                $session->getNumDoc(),
                $session->getAnyanyaca(),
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
