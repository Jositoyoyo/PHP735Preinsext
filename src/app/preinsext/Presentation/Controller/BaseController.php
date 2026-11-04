<?php

namespace Preinsext\Presentation\Controller;

use Preinsext\Presentation\Session\PreinsextSessionService;
use Preinsext\Presentation\Wizard\SolicitudWizardService;

abstract class BaseController extends \Base\Shared\Presentation\Controller\WebController
{

    /** @var PreinsextSessionService|null */
    protected $sessionService = null;
    /** @var SolicitudWizardService|null */
    protected $wizardServices = null;

    public function setWizardService(SolicitudWizardService $wizardService): void
    {
        $this->wizardServices = $wizardService;
    }

    public function getSessionService(): PreinsextSessionService
    {
        if (!$this->sessionService)
        {
            $this->sessionService = new PreinsextSessionService($this->session);
        }

        return $this->sessionService;
    }


}
