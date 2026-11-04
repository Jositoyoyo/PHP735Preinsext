<?php

namespace Backoffice\Presentation\Controller\Security;

use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Response;

class AdministradorLogoutController extends BaseController
{

    public function __invoke(): Response
    {
        $this->getSessionService()->cerrarSesion();
        return $this->redirect('index');
    }
}
