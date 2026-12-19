<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Administrador\Delete\DeleteAdministradorUseCase;
use Backoffice\Domain\Entity\Administrador\Administrador;
use Backoffice\Domain\Repository\Administrador\AdministradorRepositoryInterface;
use Backoffice\Presentation\Controller\Administrador\AdministradorDeleteController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class AdministradorDeleteControllerTest extends TestCase
{
    /** @dataProvider deletionResults */
    public function testDisplaysTheOutcomeOfDeletion(bool $deleted, string $type, string $message): void
    {
        $admin = new Administrador('42', 'Admin', 'admin@uimp.es', 'hash', new \DateTime());
        $repository = $this->createMock(AdministradorRepositoryInterface::class);
        $repository->method('findById')->with('42')->willReturnOnConsecutiveCalls($admin, $deleted ? null : $admin);
        $repository->expects(self::once())->method('delete')->with($admin);
        $session = new Session(new MockArraySessionStorage());
        $controller = new AdministradorDeleteController(new DeleteAdministradorUseCase($repository));
        $controller->setSession($session);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $controller->setTranslator($translator);
        $generator = $this->createMock(UrlGeneratorInterface::class);
        $generator->method('generate')->with('backoffice/usuarios')->willReturn('/usuarios');
        $controller->setUrlGenerator($generator);
        $request = Request::create('/usuarios/42/eliminar', 'POST');
        $request->attributes->set('id', '42');

        self::assertTrue($controller($request)->isRedirect('/usuarios'));
        self::assertSame([$message], $session->getFlashBag()->get($type));
    }

    public function deletionResults(): array
    {
        return [
            [true, 'success', 'backoffice.users.messages.deleted'],
            [false, 'danger', 'backoffice.users.messages.delete_failed'],
        ];
    }
}
