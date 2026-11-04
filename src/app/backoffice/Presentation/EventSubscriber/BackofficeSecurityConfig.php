<?php

namespace Backoffice\Presentation\EventSubscriber;

class BackofficeSecurityConfig
{
    public static function publicControllers(): array
    {
        return [
            \Backoffice\Presentation\Controller\Security\AdministradorLoginFormController::class,
            \Backoffice\Presentation\Controller\Security\AdministradorLoginRecoverCredentialsFormController::class,
            \Backoffice\Presentation\Controller\Security\AdministradorPasswordChangeFormController::class,
            \Backoffice\Presentation\Controller\Security\AdministradorLogoutController::class,
        ];
    }            
}
