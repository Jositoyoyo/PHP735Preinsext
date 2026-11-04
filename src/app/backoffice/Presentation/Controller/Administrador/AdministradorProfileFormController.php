<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\UseCase\Administrador\UpdateProfile\AdministradorUpdateProfileNameCommand;
use Backoffice\Application\UseCase\Administrador\UpdateProfile\AdministradorUpdateProfilePasswordCommand;
use Backoffice\Application\UseCase\Administrador\UpdateProfile\AdministradorUpdateProfileUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Administrador\AdministradorProfileFormType;
use Base\Shared\Application\Result\ResultCode;
use Backoffice\Presentation\Session\AdminSessionData;

class AdministradorProfileFormController extends BaseController
{
    /** @var AdministradorUpdateProfileUseCase */
    private $updateProfileUseCase;

    /** @var AdministradorProfileFormType */
    private $profileFormType;

    public function __construct(AdministradorUpdateProfileUseCase $updateProfileUseCase, AdministradorProfileFormType $profileFormType)
    {
        $this->updateProfileUseCase = $updateProfileUseCase;
        $this->profileFormType = $profileFormType;
    }

    public function __invoke(Request $request): Response
    {
        
        $sessionData = $this->getSessionService()->getSessionData();
        $adminId = $sessionData->getAdminId();

        if ($adminId === null) {
            return $this->redirect('index');
        }

        if ($request->isMethod('POST')) {
            return $this->handlePostRequest($request, $adminId, $sessionData);
        }

        return $this->handleGetRequest($sessionData);
    }

    private function handleGetRequest(AdminSessionData $sessionData): Response
    {
        $this->profileFormType->createForm([
            'nombre' => $sessionData->getNombre(),
        ]);

        return $this->render('@backoffice/pages/administrador/perfil/form/index.html.twig', [
            'form' => $this->profileFormType->getForm()->createView(),
            'email' => $sessionData->getEmail(),
            'isSuperUser' => $sessionData->isSuperUser(),
        ]);
    }

    private function handlePostRequest(Request $request, string $adminId, AdminSessionData $sessionData): Response
    {
        $this->profileFormType->createForm([
            'nombre' => $sessionData->getNombre(),
        ]);

        $data = $request->request->all('admin_profile_form');
        $action = (string) ($request->request->get('profile_action') ?? '');
        $result = $action === 'password'
            ? $this->updateProfileUseCase->updatePassword(new AdministradorUpdateProfilePasswordCommand($adminId, (string) ($data['password'] ?? ''), (string) ($data['confirm_password'] ?? '')))
            : $this->updateProfileUseCase->updateNombre(new AdministradorUpdateProfileNameCommand($adminId, (string) ($data['nombre'] ?? '')));

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST) {
            $field = $action === 'password' ? 'password' : 'nombre';
            $this->profileFormType->setErrorsList([
                $field => $result->getMessage(),
            ]);

            return $this->render('@backoffice/pages/administrador/perfil/form/index.html.twig', [
                'form' => $this->profileFormType->getForm()->createView(),
                'email' => $sessionData->getEmail(),
                'isSuperUser' => $sessionData->isSuperUser(),
            ]);
        }

        if ($action !== 'password') {
            $this->getSessionService()->refreshAdminName((string) ($data['nombre'] ?? $sessionData->getNombre()));
        }

        $this->flashBag('success', 'backoffice.profile.messages.saved');
        return $this->redirect('backoffice/perfil');
    }
}
