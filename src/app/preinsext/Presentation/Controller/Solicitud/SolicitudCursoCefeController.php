<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudCursoCefeController extends \Preinsext\Presentation\Controller\BaseController
{
    

    public function __invoke(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            return $this->handleActionRequest($request);
        }

        return $this->handleViewRequest();
    }

    private function handleViewRequest(): Response
    {
         return $this->redirect('preinsext.solicitud.alojamiento');
    }

    private function handleActionRequest(Request $request): Response
    {
        return $this->redirect('preinsext.solicitud.alojamiento');
    }
}
