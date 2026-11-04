<?php

namespace Backoffice\Presentation\Controller\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormInterface;
use Base\Shared\Application\Result\ResultCode;
use Backoffice\Application\UseCase\Security\Login\AdministradorLoginCommand;
use Backoffice\Application\ReadModel\Administrador\AdministradorLoginResponseReadModel;
use Backoffice\Application\UseCase\Security\Login\AdministradorLoginUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Security\LoginFormType;

class AdministradorLoginFormController extends BaseController
{

    /** @var AdministradorLoginUseCase */
    private $loginUseCase;
    /** @var LoginFormType */
    private $loginFormType;

    public function __construct(AdministradorLoginUseCase $loginUseCase, LoginFormType $loginFormType)
    {
        $this->loginUseCase = $loginUseCase;
        $this->loginFormType = $loginFormType;
    }

    public function __invoke(Request $request): Response
    {
        
        if (($sessionRedirect = $this->redirectForCurrentSession()) !== null) 
        {
            return $sessionRedirect;
        }

        if ($request->isMethod('POST')) 
        {
            if (($response = $this->processSubmittedForm($request)) !== null) 
            {
                return $response;
            }
        }

        return $this->render('@backoffice/pages/security/login/form/index.html.twig', [
            'form' => $this->buildForm()->createView()
        ]);

    }

    private function redirectForCurrentSession(): ?Response
    {
        $sessionData = $this->getSessionService()->getSessionData();
        if ($sessionData->isPasswordChangeRequired()) 
        {
            return $this->redirect('backoffice/password/nuevo');
        }

        if ($sessionData->isAuthenticated()) 
        {
            return $this->redirect('backoffice/panel');
        }

        return null;
    }

    private function buildForm(): FormInterface
    {
        $this->loginFormType->createForm();
        return $this->loginFormType->getForm();
    }

    private function processSubmittedForm(Request $request): ?Response
    {
        $data = $request->request->all('login_form');

        $result = $this->loginUseCase->execute(
            new AdministradorLoginCommand(
                $data['email'] ?? '',
                $data['password'] ?? ''
            )
        );

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('index');
        }

        return $this->handleSuccessfulLogin($result->getData());
    }

    private function handleSuccessfulLogin(AdministradorLoginResponseReadModel $login): Response
    {
        if ($login->requiresPasswordChange()) 
        {
            $this->getSessionService()->iniciarCambioPasswordDesdeLogin($login);
            return $this->redirect('backoffice/password/nuevo');
        }

        $this->getSessionService()->iniciarSesionDesdeLogin($login);
        return $this->redirect('backoffice/panel');

    }
}
