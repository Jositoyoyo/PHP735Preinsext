<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Presentation\Controller\Administrador\AdministradorSendCredentialsController;
use Base\Shared\Contract\CommandRunner\CommandRequest;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class AdministradorSendCredentialsControllerTest extends TestCase
{
    public function testQueuesCommandWithAdministratorId(): void
    {
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::once())->method('runAsync')->with(self::callback(
            static function (CommandRequest $request): bool {
                return $request->toArray() === [
                    'php', 'console-app.php', 'backoffice:user-send-credentials', '--codnum=42',
                ];
            }
        ));
        $generator = $this->createMock(UrlGeneratorInterface::class);
        $generator->method('generate')->with('backoffice/usuarios')->willReturn('/usuarios');
        $controller = new AdministradorSendCredentialsController($runner);
        $controller->setSession(new Session(new MockArraySessionStorage()));
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $controller->setUrlGenerator($generator);
        $request = Request::create('/usuarios/42/enviar-credenciales');
        $request->attributes->set('id', '42');

        self::assertTrue($controller($request)->isRedirect('/usuarios'));
    }
}
