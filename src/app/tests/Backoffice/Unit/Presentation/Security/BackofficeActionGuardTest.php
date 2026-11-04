<?php

namespace Tests\Backoffice\Unit\Presentation\Security;

use Backoffice\Presentation\Abstractions\Session\AdminSessionServiceInterface;
use Backoffice\Presentation\Security\BackofficeActionGuard;
use Backoffice\Presentation\Session\AdminSessionData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class BackofficeActionGuardTest extends TestCase
{
    public function testValidatesSubmittedCsrfToken(): void
    {
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->expects(self::once())
            ->method('isTokenValid')
            ->with(self::callback(static function (CsrfToken $token): bool {
                return $token->getId() === 'authenticate' && $token->getValue() === 'submitted';
            }))
            ->willReturn(true);
        $guard = new BackofficeActionGuard(
            $csrf,
            $this->createMock(AdminSessionServiceInterface::class)
        );

        self::assertTrue($guard->hasValidCsrf(
            Request::create('/action', 'POST', ['_token' => 'submitted'])
        ));
    }

    public function testRejectsInvalidCsrfToken(): void
    {
        $csrf = $this->createMock(CsrfTokenManagerInterface::class);
        $csrf->method('isTokenValid')->willReturn(false);
        $guard = new BackofficeActionGuard(
            $csrf,
            $this->createMock(AdminSessionServiceInterface::class)
        );

        self::assertFalse($guard->hasValidCsrf(Request::create('/action', 'POST')));
    }

    public function testReportsSuperUserFromSession(): void
    {
        $sessionData = AdminSessionData::empty();
        $sessionData->setSuperUser(true);
        $session = $this->createMock(AdminSessionServiceInterface::class);
        $session->expects(self::once())->method('getSessionData')->willReturn($sessionData);
        $guard = new BackofficeActionGuard(
            $this->createMock(CsrfTokenManagerInterface::class),
            $session
        );

        self::assertTrue($guard->isSuperUser());
    }

    public function testReportsNonSuperUserFromSession(): void
    {
        $sessionData = AdminSessionData::empty();
        $session = $this->createMock(AdminSessionServiceInterface::class);
        $session->method('getSessionData')->willReturn($sessionData);
        $guard = new BackofficeActionGuard(
            $this->createMock(CsrfTokenManagerInterface::class),
            $session
        );

        self::assertFalse($guard->isSuperUser());
    }
}
