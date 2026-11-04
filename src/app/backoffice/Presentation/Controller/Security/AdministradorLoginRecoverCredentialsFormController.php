<?php

namespace Backoffice\Presentation\Controller\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Security\RecoverCredentialsFormType;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Functional/LoginRecoverCredentialsFormControllerTest.php --do-not-cache-result
class AdministradorLoginRecoverCredentialsFormController extends BaseController
{
    /** @var CommandRunnerInterface */
    private $commandRunner;

    /** @var RecoverCredentialsFormType */
    private $recoverCredentialsFormType;

    public function __construct(CommandRunnerInterface $commandRunner, RecoverCredentialsFormType $recoverCredentialsFormType)
    {
        $this->commandRunner = $commandRunner;
        $this->recoverCredentialsFormType = $recoverCredentialsFormType;
    }

    public function __invoke(Request $request): Response
    {

        if ($this->getSessionService()->getSessionData()->isAuthenticated()) 
        {
            return $this->redirect('backoffice/panel');
        }

        if ($request->isMethod('POST')) 
        {
            return $this->handlePostRequest($request);
        }

        return $this->handleGetRequest();

    }

    private function handleGetRequest(): Response
    {
        $this->recoverCredentialsFormType->createForm();
        $form = $this->recoverCredentialsFormType->getForm();

        return $this->render('@backoffice/pages/security/recover_credentials/form/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    private function handlePostRequest(Request $request): Response
    {
        $this->recoverCredentialsFormType->createForm();

        $data = $request->request->all('recover_credentials_form');
        $email = $data['email'] ?? '';

        // llamamos al caso de uso mediante un command
        $this->commandRunner->runAsync(
            CommandRequest::fromParts([
                'php',
                'console-app.php',
                'backoffice:security-recover-credentials',
                '--email=' . $email,
            ])
        );

        $this->flashBag('success', 'backoffice.login.recover.messages.sent');
        return $this->redirect('index');
        
    }
}
