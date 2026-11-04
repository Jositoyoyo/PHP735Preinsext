<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\Delete\DeleteTasaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Security\BackofficeActionGuard;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TasaDeleteController extends BaseController
{
    
    /** @var DeleteTasaUseCase */ 
    private $useCase;
    /** @var BackofficeActionGuard */
    private $guard;

    public function __construct(DeleteTasaUseCase $useCase, BackofficeActionGuard $guard)
    {
        $this->useCase = $useCase;
        $this->guard = $guard;
    }

    public function __invoke(Request $request): Response
    {
        if ($response = $this->rejectInvalidCsrf($request)) 
        {
            return $response;
        }

        if ($response = $this->rejectNonSuperUser()) {
            return $response;
        }

        $tasaId = trim((string) $request->attributes->get('id', ''));
        $result = $this->useCase->execute($tasaId);
        $this->flashBag($result->isSuccess() ? 'success' : 'danger', $result->getMessage());
        return $this->redirect('backoffice/tasas');

    }

    private function rejectInvalidCsrf(Request $request): ?Response
    {
        if ($this->guard->hasValidCsrf($request)) 
        {
            return null;
        }

        $this->flashBag('danger', 'backoffice.tasas.messages.forbidden');
        return $this->redirect('backoffice/tasas');
    }

    private function rejectNonSuperUser(): ?Response
    {
        if (!$this->guard->isSuperUser()) 
        {
            $this->flashBag('danger', 'backoffice.tasas.messages.forbidden');
            return $this->redirect('backoffice/panel');
        }

        return null;
    }


}
