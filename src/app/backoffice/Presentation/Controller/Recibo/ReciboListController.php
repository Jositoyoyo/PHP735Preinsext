<?php

namespace Backoffice\Presentation\Controller\Recibo;

use Backoffice\Application\UseCase\Recibo\Listing\ReciboListUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ReciboListController extends BaseController
{
    /** @var ReciboListUseCase */
    private $useCase;

    public function __construct(ReciboListUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(Request $request): Response
    {
        $solicitudId = $request->attributes->get('solicitudId', '');
        $result = $this->useCase->execute($solicitudId);

        if ($result->isFailure()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/solicitudes/gestionar', ['codnum' => $solicitudId]);
        }

        $data = $result->getData();

        return $this->render('@backoffice/pages/recibo/list/index.html.twig', [
            'solicitud' => $data['solicitud'],
            'recibos'   => $data['recibos'],
        ]);
    }
}