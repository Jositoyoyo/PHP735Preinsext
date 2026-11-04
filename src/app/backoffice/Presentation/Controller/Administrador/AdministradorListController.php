<?php

namespace Backoffice\Presentation\Controller\Administrador;

use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\UseCase\Administrador\Listing\ListAdministradoresUseCase;
use Backoffice\Presentation\Controller\BaseController;

class AdministradorListController extends BaseController
{
    /** @var ListAdministradoresUseCase */
    private $listAdministradorsUseCase;

    public function __construct(ListAdministradoresUseCase $listAdministradorsUseCase)
    {
        $this->listAdministradorsUseCase = $listAdministradorsUseCase;
    }

    public function __invoke(): Response
    {
        $result = $this->listAdministradorsUseCase->execute();
        $users = $result->getData()->getItems();

        return $this->render('@backoffice/pages/administrador/usuario/list/index.html.twig', [
            'users' => $users,
        ]);
    }
}
