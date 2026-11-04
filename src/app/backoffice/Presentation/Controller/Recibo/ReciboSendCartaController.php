<?php

namespace Backoffice\Presentation\Controller\Recibo;

use Backoffice\Application\UseCase\Recibo\Carta\SendCartaConfirmacionMatriculaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ReciboSendCartaController extends BaseController
{

    /** @var SendCartaConfirmacionMatriculaUseCase */
    private $useCase;

    public function __construct(SendCartaConfirmacionMatriculaUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(Request $request): Response
    {
        $solicitudId = $request->attributes->get('solicitudId', '');
        $nota = $request->request->get('nota', '');
        if (!$this->handleCsrfToken($request)) 
        {
            $this->flashBag('danger', 'app.solicitudes.recibos.messages.csrf_invalid');
            return $this->redirect('backoffice/solicitudes/recibos', ['solicitudId' => $solicitudId]);
        }

        $result = $this->useCase->execute($solicitudId, $nota);
        $this->flashBag($result->isSuccess() ? 'success' : 'danger', $result->getMessage());

        return $this->redirect('backoffice/solicitudes/recibos', ['solicitudId' => $solicitudId]);
    }
}
