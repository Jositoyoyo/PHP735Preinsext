<?php

namespace Backoffice\Presentation\Security;

use Backoffice\Presentation\Abstractions\Session\AdminSessionServiceInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

final class BackofficeActionGuard
{
    
    /** @var CsrfTokenManagerInterface */
    private $csrfTokenManager;
    /** @var AdminSessionServiceInterface */
    private $sessionService;

    public function __construct(CsrfTokenManagerInterface $csrfTokenManager, AdminSessionServiceInterface $sessionService) 
    {
        $this->csrfTokenManager = $csrfTokenManager;
        $this->sessionService = $sessionService;
    }

    public function hasValidCsrf(Request $request, string $tokenId = 'authenticate'): bool
    {
        $submittedToken = (string) $request->request->get('_token', '');
        return $this->csrfTokenManager->isTokenValid(
            new CsrfToken($tokenId, $submittedToken)
        );
    }

    public function isSuperUser(): bool
    {
        return $this->sessionService->getSessionData()->isSuperUser();
    }
}
