<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Backoffice\Application\UseCase\Administrador\Get\GetAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Update\UpdateAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Update\UpdateAdministradorUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Administrador\AdministradorFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class AdministradorEditFormController extends BaseController
{
    /** @var GetAdministradorUseCase */
    private $getAdministradorUseCase;
    /** @var UpdateAdministradorUseCase */
    private $updateAdministradorUseCase;
    /** @var AdministradorFormType */
    private $administradorFormType;

    public function __construct(GetAdministradorUseCase $getAdministradorUseCase, UpdateAdministradorUseCase $updateAdministradorUseCase, AdministradorFormType $administradorFormType)
    {
        $this->getAdministradorUseCase = $getAdministradorUseCase;
        $this->updateAdministradorUseCase = $updateAdministradorUseCase;
        $this->administradorFormType = $administradorFormType;
    }

    public function __invoke(Request $request): Response
    {
        $id = trim((string) $request->attributes->get('id'));
        if ($this->isCurrentAdministratorId($id)) {
            $this->flashBag('danger', 'backoffice.users.messages.self_action_forbidden');
            return $this->redirect('backoffice/usuarios');
        }
        $result = $this->getAdministradorUseCase->execute($id);
        if ($result->getStatusCode() !== ResultCode::OK) {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/usuarios');
        }

        $admin = $result->getData();
        $this->administradorFormType->createForm([
            'nombre' => $admin->getNombre(),
            'email' => $admin->getEmail(),
            'is_superuser' => $admin->isSuperUser(),
            'is_active' => $admin->isActive(),
        ]);
        $form = $this->administradorFormType->getForm();

        if ($request->isMethod('POST')) {
            $data = $request->request->all('admin_user_form');
            $result = $this->updateAdministradorUseCase->execute($id, UpdateAdministradorCommand::fromArray($data));
            if ($result->getStatusCode() === ResultCode::BAD_REQUEST) {
                $this->administradorFormType->setErrorsList([
                    'nombre' => $result->getMessage(),
                    'email' => $result->getMessage(),
                ]);
            } else {
                $this->flashBag('success', 'backoffice.users.messages.saved');
                return $this->redirect('backoffice/usuarios');
            }
        }

        return $this->render('@backoffice/pages/administrador/usuario/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => true,
            'admin' => $admin,
        ]);
    }
}
