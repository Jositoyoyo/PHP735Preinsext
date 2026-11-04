<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\Result;
use Base\Shared\Application\Result\ResultCode;
use Backoffice\Application\UseCase\Administrador\Create\CreateAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Create\CreateAdministradorUseCase;
use Backoffice\Application\ReadModel\Administrador\AdministradorDetailReadModel;
use Backoffice\Application\UseCase\Administrador\Get\GetAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Update\UpdateAdministradorCommand;
use Backoffice\Application\UseCase\Administrador\Update\UpdateAdministradorUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Administrador\AdministradorFormType;
use Symfony\Component\Form\FormInterface;

class AdministradorFormController extends BaseController
{
    /** @var CreateAdministradorUseCase */
    private $createAdministradorUseCase;

    /** @var GetAdministradorUseCase */
    private $getAdministradorUseCase;

    /** @var UpdateAdministradorUseCase */
    private $updateAdministradorUseCase;

    /** @var AdministradorFormType */
    private $administradorFormType;

    public function __construct(
        CreateAdministradorUseCase $createAdministradorUseCase,
        GetAdministradorUseCase $getAdministradorUseCase,
        UpdateAdministradorUseCase $updateAdministradorUseCase,
        AdministradorFormType $administradorFormType
    ) {
        $this->createAdministradorUseCase = $createAdministradorUseCase;
        $this->getAdministradorUseCase = $getAdministradorUseCase;
        $this->updateAdministradorUseCase = $updateAdministradorUseCase;
        $this->administradorFormType = $administradorFormType;
    }

    public function __invoke(Request $request): Response
    {
        $id = $this->resolveAdminId($request);
        $isEdit = $id !== null;

        $adminResult = $this->loadAdmin($id);
        if ($adminResult->getStatusCode() !== ResultCode::OK) 
        {
            $this->flashBag('danger', $adminResult->getMessage());
            return $this->redirect('backoffice/usuarios');
        }

        $admin = $adminResult->getData();
        $form = $this->buildForm($admin);

        if ($request->isMethod('POST')) {
            $response = $this->processSubmittedForm($request, $id);
            if ($response !== null) {
                return $response;
            }
        }

        return $this->renderForm($form, $isEdit, $admin);
    }

    private function resolveAdminId(Request $request): ?string
    {
        $id = $request->attributes->get('id');
        return $id !== null ? trim((string) $id) : null;
    }

    private function loadAdmin(?string $id): Result
    {
        if ($id === null) 
        {
            return Result::ok();
        }

        return $this->getAdministradorUseCase->execute($id);
    }

    private function renderForm(FormInterface $form, bool $isEdit, ?AdministradorDetailReadModel $admin): Response
    {
        return $this->render('@backoffice/pages/administrador/usuario/form/index.html.twig', [
            'form' => $form->createView(),
            'isEdit' => $isEdit,
            'admin' => $admin,
        ]);
    }

    private function buildForm(?AdministradorDetailReadModel $admin): FormInterface
    {
        $initialData = [];
        if ($admin !== null) {
            $initialData = [
                'nombre' => $admin->getNombre(),
                'email' => $admin->getEmail(),
                'is_superuser' => $admin->isSuperUser(),
                'is_active' => $admin->isActive(),
            ];
        }

        $this->administradorFormType->createForm($initialData);

        return $this->administradorFormType->getForm();
    }

    private function processSubmittedForm(Request $request, ?string $id): ?Response
    {
        $data = $request->request->all('admin_user_form');
        $isEdit = $id !== null;
        $result = $this->saveAdmin($id, $data);

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST) {
            $this->addFormErrors($result->getMessage());

            return null;
        }

        return $this->redirectAfterSave($isEdit);
    }

    private function saveAdmin(?string $id, array $data): Result
    {
        if ($id !== null) {
            return $this->updateAdministradorUseCase->execute($id, UpdateAdministradorCommand::fromArray($data));
        }

        return $this->createAdministradorUseCase->execute(CreateAdministradorCommand::fromArray($data));
    }

    private function addFormErrors(string $message): void
    {
        $this->administradorFormType->setErrorsList([
            'nombre' => $message,
            'email' => $message,
        ]);
    }

    private function redirectAfterSave(bool $isEdit): Response
    {
        $message = $isEdit
            ? 'backoffice.users.messages.saved'
            : 'backoffice.users.messages.created';

        $this->flashBag('success', $message);

        return $this->redirect('backoffice/usuarios');
    }
}
