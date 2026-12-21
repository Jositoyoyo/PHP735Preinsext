<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Backoffice\Application\UseCase\Administrador\Create\CreateAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Create\CreateAdministradorUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Administrador\AdministradorFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class AdministradorCreateFormController extends BaseController
{
    /** @var CreateAdministradorUseCase */
    private $createAdministradorUseCase;
    /** @var AdministradorFormType */
    private $administradorFormType;

    public function __construct(CreateAdministradorUseCase $createAdministradorUseCase, AdministradorFormType $administradorFormType)
    {
        $this->createAdministradorUseCase = $createAdministradorUseCase;
        $this->administradorFormType = $administradorFormType;
    }

    public function __invoke(Request $request): Response
    {
        $this->administradorFormType->createForm([]);
        $form = $this->administradorFormType->getForm();

        if ($request->isMethod('POST')) {
            $data = $request->request->all('admin_user_form');
            $result = $this->createAdministradorUseCase->execute(CreateAdministradorCommand::fromArray($data));
            if ($result->getStatusCode() === ResultCode::BAD_REQUEST) {
                $this->administradorFormType->setErrorsList([
                    'nombre' => $result->getMessage(),
                    'email' => $result->getMessage(),
                ]);
            } else {
                $this->flashBag('success', 'backoffice.users.messages.created');
                return $this->redirect('backoffice/usuarios');
            }
        }

        return $this->render('@backoffice/pages/administrador/usuario/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => false,
            'admin' => null,
        ]);
    }
}