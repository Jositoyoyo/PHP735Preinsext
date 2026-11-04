<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Backoffice\Application\UseCase\Solicitud\Delete\SolicitudDeleteUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudDeleteController extends BaseController
{
    /** @var SolicitudDeleteUseCase */
    private $deleteSolicitudUseCase;

    public function __construct(SolicitudDeleteUseCase $deleteSolicitudUseCase)
    {
        $this->deleteSolicitudUseCase = $deleteSolicitudUseCase;
    }

    public function __invoke(Request $request): Response
    {
        $codnum = trim((string) $request->attributes->get('codnum', ''));

        if (!$this->handleCsrfToken($request)) {
            $this->flashBag('danger', 'app.solicitudes.form.messages.csrf_invalid');
            return $this->redirect('backoffice/solicitudes/gestionar', ['codnum' => $codnum]);
        }

        $result = $this->deleteSolicitudUseCase->execute($codnum);

        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', $result->getMessage());
            return $this->redirect('backoffice/solicitudes');
        }

        $this->flashBag('danger', $result->getMessage());

        if ($result->getStatusCode() === ResultCode::NOT_FOUND) {
            return $this->redirect('backoffice/solicitudes');
        }

        return $this->redirect('backoffice/solicitudes/gestionar', ['codnum' => $codnum]);
    }
}
