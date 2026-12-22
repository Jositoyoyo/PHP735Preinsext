<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Administrador\Delete\DeleteAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Get\GetAdministradorUseCase;
use Backoffice\Application\UseCase\Administrador\Update\UpdateAdministradorUseCase;
use Backoffice\Presentation\Controller\Administrador\AdministradorDeleteController;
use Backoffice\Presentation\Controller\Administrador\AdministradorEditFormController;
use Backoffice\Presentation\Controller\Administrador\AdministradorSendCredentialsController;
use Backoffice\Presentation\Form\Administrador\AdministradorFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Contract\CommandRunner\CommandRunnerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class AdministradorSelfActionsTest extends TestCase
{
    /** @dataProvider ownActions */
    public function testRejectsActionsOnOwnAccount(string $action, string $method, string $id): void
    {
        $get = $this->createMock(GetAdministradorUseCase::class);
        $get->expects(self::never())->method('execute');
        $update = $this->createMock(UpdateAdministradorUseCase::class);
        $update->expects(self::never())->method('execute');
        $delete = $this->createMock(DeleteAdministradorUseCase::class);
        $delete->expects(self::never())->method('execute');
        $runner = $this->createMock(CommandRunnerInterface::class);
        $runner->expects(self::never())->method('runAsync');

        if ($action === 'edit') {
            $controller = new AdministradorEditFormController($get, $update, $this->createMock(AdministradorFormType::class));
        } elseif ($action === 'delete') {
            $controller = new AdministradorDeleteController($delete);
        } else {
            $controller = new AdministradorSendCredentialsController($runner);
        }

        $session = new Session(new MockArraySessionStorage());
        $sessionData = AdminSessionData::empty();
        $sessionData->setAdminId('42');
        $session->set('backoffice_session', $sessionData);
        $controller->setSession($session);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $generator = $this->createMock(UrlGeneratorInterface::class);
        $generator->method('generate')->with('backoffice/usuarios')->willReturn('/usuarios');
        $controller->setUrlGenerator($generator);
        $request = Request::create('/usuarios/' . $id, $method);
        $request->attributes->set('id', $id);

        self::assertTrue($controller($request)->isRedirect('/usuarios'));
        self::assertSame(['backoffice.users.messages.self_action_forbidden'], $session->getFlashBag()->get('danger'));
    }

    public function ownActions(): array
    {
        return [
            ['edit', 'GET', '42'],
            ['edit', 'POST', '042'],
            ['delete', 'POST', '042'],
            ['credentials', 'POST', '042'],
        ];
    }

    public function testOwnActionsAreDisabledAndOtherActionsRemainAvailable(): void
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 5) . '/backoffice/Presentation/Views/pages/administrador/usuario/list');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addFilter(new TwigFilter('trans', static function ($value) { return $value; }));
        $twig->addFunction(new TwigFunction('path', static function ($route) { return '/' . $route; }));
        $sessionData = AdminSessionData::empty();
        $sessionData->setAdminId('42');
        $twig->addFunction(new TwigFunction('sessionData', static function () use ($sessionData) { return $sessionData; }));

        $own = $twig->render('_actions.html.twig', ['user' => ['id' => '42']]);
        self::assertSame(3, substr_count($own, ' disabled'));
        self::assertStringNotContainsString('<a ', $own);
        self::assertStringNotContainsString('<form ', $own);

        $other = $twig->render('_actions.html.twig', ['user' => ['id' => '43']]);
        self::assertStringNotContainsString(' disabled', $other);
        self::assertStringContainsString('backoffice/usuarios/editar', $other);
        self::assertStringContainsString('backoffice/usuarios/credenciales', $other);
        self::assertStringContainsString('backoffice/usuarios/eliminar', $other);
    }
}
