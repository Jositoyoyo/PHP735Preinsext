<?php

namespace Backoffice\Presentation\Controller;

use Backoffice\Presentation\Session\BackofficeSessionService;

abstract class BaseController extends \Base\Shared\Presentation\Controller\WebController
{
    
    /** @var BackofficeSessionService|null */
    protected $sessionService;

    public function getSessionService(): BackofficeSessionService
    {
        if (!$this->sessionService) 
        {
            $this->sessionService = new BackofficeSessionService($this->session);
        }

        return $this->sessionService;
    }

    public function isSuperUser() : bool
    {
        return $this->getSessionService()->getSessionData()->isSuperUser();
    }
}
