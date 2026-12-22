<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;

class AdministradorSendCredentialsController extends BaseController
{
    
    /** @var CommandRunnerInterface */
    private $commandRunner;

    public function __construct(CommandRunnerInterface $commandRunner)
    {
        $this->commandRunner = $commandRunner;
    }

    public function __invoke(Request $request): Response
    {
        
        if (!$codnum = $request->attributes->get('id')) 
        {
            $this->flashBag('danger', 'backoffice.users.messages.not_found');
            return $this->redirect('backoffice/usuarios');
        }

        if ($this->isCurrentAdministratorId(trim((string) $codnum))) {
            $this->flashBag('danger', 'backoffice.users.messages.self_action_forbidden');
            return $this->redirect('backoffice/usuarios');
        }

        $this->commandRunner->runAsync(
            CommandRequest::fromParts([
                'php',
                'console-app.php',
                'backoffice:user-send-credentials',
                '--codnum=' . $codnum,
            ])
        );

        $this->flashBag('success', 'backoffice.users.messages.credentials_sent');
        return $this->redirect('backoffice/usuarios');

    }
}
