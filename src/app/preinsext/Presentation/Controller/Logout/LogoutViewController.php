<?php

namespace Preinsext\Presentation\Controller\Logout;

use Symfony\Component\HttpFoundation\Response;

class LogoutViewController extends \Base\Shared\Presentation\Controller\WebController
{
    public function __invoke(): Response
    {
        $this->session->invalidate();
        return $this->render('@preinsext/pages/logout/index.html.twig');
    }
}