<?php

namespace Backoffice\Presentation\Controller\Recibo;

use Backoffice\Application\UseCase\Recibo\Carta\GenerateCartaConfirmacionMatriculaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ReciboGenerateCartaController extends BaseController
{

    /** @var GenerateCartaConfirmacionMatriculaUseCase */
    private $useCase;

    public function __construct(GenerateCartaConfirmacionMatriculaUseCase $useCase)
    {
        $this->useCase = $useCase;
    }
    public function __invoke(Request $request): Response
    {

        $result = $this->useCase->execute(
            $request->attributes->get('solicitudId', '')
        );

        if ($result->isFailure()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->render('@backoffice/generic/index.html.twig', []);
        }

        $dataDocument = $result->getData();

        return new Response(
            $dataDocument->getContent(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf;',
                'Content-Disposition' => 'inline',
            ]
        );
    }
}
