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

    protected function isCurrentAdministratorId(string $id): bool
    {
        $currentId = $this->getSessionService()->getSessionData()->getAdminId();
        if ($currentId === null || $id === '' || !ctype_digit($id) || !ctype_digit($currentId)) {
            return false;
        }

        return ltrim($id, '0') === ltrim($currentId, '0');
    }
}
