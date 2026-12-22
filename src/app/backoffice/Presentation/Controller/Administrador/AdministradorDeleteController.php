<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\UseCase\Administrador\Delete\DeleteAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Delete\DeleteAdministradorUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;

class AdministradorDeleteController extends BaseController
{
    /** @var DeleteAdministradorUseCase */
    private $deleteAdministradorUseCase;

    public function __construct(DeleteAdministradorUseCase $deleteAdministradorUseCase)
    {
        $this->deleteAdministradorUseCase = $deleteAdministradorUseCase;
    }

    public function __invoke(Request $request): Response
    {
        $id = trim((string) $request->attributes->get('id', ''));
        if ($id <= 0) {
            $this->flashBag('danger', 'backoffice.users.messages.not_found');
            return $this->redirect('backoffice/usuarios');
        }

        if ($this->isCurrentAdministratorId($id)) {
            $this->flashBag('danger', 'backoffice.users.messages.self_action_forbidden');
            return $this->redirect('backoffice/usuarios');
        }

        $result = $this->deleteAdministradorUseCase->execute(new DeleteAdministradorCommand($id));

        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', 'backoffice.users.messages.deleted');
        } else {
            $this->flashBag('danger', $result->getMessage());
        }

        return $this->redirect('backoffice/usuarios');
    }
}
