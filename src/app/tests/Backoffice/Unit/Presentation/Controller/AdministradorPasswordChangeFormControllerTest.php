<?php

namespace Tests\Backoffice\Unit\Presentation\Controller;

use Backoffice\Application\UseCase\Security\ChangePassword\AdministradorChangePasswordCommand;
use Backoffice\Application\UseCase\Security\ChangePassword\AdministradorChangePasswordUseCase;
use Backoffice\Presentation\Controller\Security\AdministradorPasswordChangeFormController;
use Backoffice\Presentation\Form\Security\PasswordChangeFormFactory;
use Backoffice\Presentation\Form\Security\PasswordChangeFormType;
use Backoffice\Presentation\Session\AdminSessionData;
use Base\Shared\Application\Result\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Csrf\CsrfExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Contracts\Translation\TranslatorInterface;

class AdministradorPasswordChangeFormControllerTest extends TestCase
{
    public function testInvalidPostRendersErrorOnTheForm(): void
    {
        $useCase = $this->createMock(AdministradorChangePasswordUseCase::class);
        $useCase->expects(self::once())->method('execute')->with(self::callback(
            static function (AdministradorChangePasswordCommand $command): bool {
                return $command->adminId === '5' && $command->password === 'short';
            }
        ))->willReturn(Result::badRequest('password.invalid'));
        $session = $this->session(true);
        $controller = $this->controller($useCase, $session);
        $request = Request::create('/password/nuevo', 'POST', [
            'password_change_form' => ['password' => 'short', 'confirm_password' => 'different'],
        ]);

        self::assertSame(200, $controller($request)->getStatusCode());
        $form = $controller->renderData['form'];
        self::assertCount(1, $form['password']->vars['errors']);
        self::assertSame('password.invalid', $form['password']->vars['errors'][0]->getMessage());
        self::assertSame('', $form['password']->vars['value']);
        self::assertSame('', $form['confirm_password']->vars['value']);
        self::assertNotNull($session->get('backoffice_session'));
    }

    public function testGetRendersFormWithoutCallingUseCase(): void
    {
        $useCase = $this->createMock(AdministradorChangePasswordUseCase::class);
        $useCase->expects(self::never())->method('execute');
        $controller = $this->controller($useCase, $this->session(true));

        self::assertSame(200, $controller(Request::create('/password/nuevo'))->getStatusCode());
        self::assertArrayHasKey('form', $controller->renderData);
    }

    public function testSuccessfulPostClearsSessionAndRedirects(): void
    {
        $useCase = $this->createMock(AdministradorChangePasswordUseCase::class);
        $useCase->expects(self::once())->method('execute')->willReturn(Result::ok());
        $session = $this->session(true);
        $controller = $this->controller($useCase, $session);
        $request = Request::create('/password/nuevo', 'POST', [
            'password_change_form' => ['password' => 'newpassword', 'confirm_password' => 'newpassword'],
        ]);

        self::assertTrue($controller($request)->isRedirect('/'));
        self::assertNull($session->get('backoffice_session'));
        self::assertSame(['backoffice.password_change.messages.saved'], $session->getFlashBag()->get('success'));
    }

    public function testUnauthorizedSessionRedirectsWithoutCallingUseCase(): void
    {
        $useCase = $this->createMock(AdministradorChangePasswordUseCase::class);
        $useCase->expects(self::never())->method('execute');
        $controller = $this->controller($useCase, $this->session(false));

        self::assertTrue($controller(Request::create('/password/nuevo', 'POST'))->isRedirect('/'));
        self::assertSame([], $controller->renderData);
    }

    private function session(bool $authorized): Session
    {
        $session = new Session(new MockArraySessionStorage());
        $data = AdminSessionData::empty();
        $data->setAdminId('5');
        $data->setPasswordChangeRequired($authorized);
        $session->set('backoffice_session', $data);
        return $session;
    }

    private function controller(AdministradorChangePasswordUseCase $useCase, Session $session): AdministradorPasswordChangeFormController
    {
        $factory = Forms::createFormFactoryBuilder()
            ->addExtension(new CsrfExtension(new CsrfTokenManager()))
            ->addType(new PasswordChangeFormFactory())
            ->getFormFactory();
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);
        $formType = new PasswordChangeFormType($factory);
        $formType->setTranslator($translator);
        $controller = new class($useCase, $formType) extends AdministradorPasswordChangeFormController {
            /** @var array */
            public $renderData = [];

            public function render(string $template, array $data = [], int $status = Response::HTTP_OK, array $headers = []): Response
            {
                $this->renderData = $data;
                return new Response('', $status, $headers);
            }
        };
        $generator = $this->createMock(UrlGeneratorInterface::class);
        $generator->method('generate')->with('index')->willReturn('/');
        $controller->setSession($session);
        $controller->setTranslator($translator);
        $controller->setUrlGenerator($generator);
        return $controller;
    }
}
