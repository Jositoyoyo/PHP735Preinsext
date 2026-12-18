<?php

namespace Backoffice\Presentation\Controller\Security;

use Backoffice\Application\UseCase\Security\ChangePassword\AdministradorChangePasswordUseCase;
use Backoffice\Application\UseCase\Security\ChangePassword\AdministradorChangePasswordCommand;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Security\PasswordChangeFormType;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class AdministradorPasswordChangeFormController extends BaseController
{

    /** @var AdministradorChangePasswordUseCase */
    private $changePasswordUseCase;

    /** @var PasswordChangeFormType */
    private $passwordChangeFormType;

    public function __construct(AdministradorChangePasswordUseCase $changePasswordUseCase, PasswordChangeFormType $passwordChangeFormType)
    {
        $this->changePasswordUseCase = $changePasswordUseCase;
        $this->passwordChangeFormType = $passwordChangeFormType;
    }

    public function __invoke(Request $request): Response
    {

        if (!$adminId = $this->resolveAdminId()) 
        {
            return $this->redirect('index');
        }

        $form = $this->buildForm();

        if ($request->isMethod('POST')) 
        {
            if (($response = $this->processSubmittedForm($request, $adminId)) !== null) 
            {
                return $response;
            }
        }

        return $this->render('@backoffice/pages/security/password_change/form/index.html.twig', [
            'form' => $form->createView(),
        ]);

    }

    private function resolveAdminId(): ?string
    {
        $sessionData = $this->getSessionService()->getSessionData();
        if (!$sessionData->isPasswordChangeRequired() || $sessionData->getAdminId() === null) 
        {
            return null;
        }

        return $sessionData->getAdminId();
    }

    private function buildForm(): FormInterface
    {
        $this->passwordChangeFormType->createForm();
        return $this->passwordChangeFormType->getForm();
    }

    private function processSubmittedForm(Request $request, string $adminId): ?Response
    {
        $data = $request->request->all('password_change_form');
        $result = $this->changePasswordUseCase->execute(
            new AdministradorChangePasswordCommand(
                $adminId,
                (string) ($data['password'] ?? ''),
                (string) ($data['confirm_password'] ?? '')
            ));

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST) 
        {
            $this->passwordChangeFormType->setErrorsList([
                'password' => $result->getMessage(),
            ]);

            return null;
        }

        return $this->completePasswordChange();
    }

    private function completePasswordChange(): Response
    {
        $this->getSessionService()->clear();
        $this->flashBag('success', 'backoffice.password_change.messages.saved');
        return $this->redirect('index');
    }


}
