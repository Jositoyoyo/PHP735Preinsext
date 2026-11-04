<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\UseCase\Administrador\Close\CloseAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Close\CloseAdministradorUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;

class AdministradorDeleteController extends BaseController
{
    /** @var CloseAdministradorUseCase */
    private $closeAdministradorUseCase;

    public function __construct(CloseAdministradorUseCase $closeAdministradorUseCase)
    {
        $this->closeAdministradorUseCase = $closeAdministradorUseCase;
    }

    public function __invoke(Request $request): Response
    {
        $id = trim((string) $request->attributes->get('id', ''));
        if ($id <= 0) {
            $this->flashBag('danger', 'backoffice.users.messages.not_found');
            return $this->redirect('backoffice/usuarios');
        }

        $result = $this->closeAdministradorUseCase->execute(new CloseAdministradorCommand($id));

        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', 'backoffice.users.messages.deleted');
        } else {
            $this->flashBag('danger', $result->getMessage());
        }

        return $this->redirect('backoffice/usuarios');
    }
}
