<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Presentation\Controller\Security\AdministradorLoginRecoverCredentialsFormController;
use Backoffice\Presentation\Form\Security\RecoverCredentialsFormType;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class LoginRecoverCredentialsControllerTest extends TestCase
{
    public function testPostQueuesRecoverCredentialsCommandAsynchronously(): void
    {
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::once())
            ->method('runAsync')
            ->with(self::callback(static function (CommandRequest $command): bool {
                return $command->toArray() === [
                    'php',
                    'console-app.php',
                    'backoffice:security-recover-credentials',
                    '--email=admin@uimp.es',
                ];
            }));

        $formType = $this->createMock(RecoverCredentialsFormType::class);
        $formType->expects(self::once())->method('createForm');

        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->with('index')->willReturn('/');

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);

        $controller = new AdministradorLoginRecoverCredentialsFormController($runner, $formType);
        $controller->setSession(new Session(new MockArraySessionStorage()));
        $controller->setUrlGenerator($urlGenerator);
        $controller->setTranslator($translator);

        $request = Request::create('/login/recuperar', 'POST', [
            'recover_credentials_form' => ['email' => 'admin@uimp.es'],
        ]);
        $response = $controller($request);

        self::assertTrue($response->isRedirect('/'));
    }
}
