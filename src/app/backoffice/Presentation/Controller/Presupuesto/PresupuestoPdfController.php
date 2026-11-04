<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\DocumentDownload\DownloadPresupuestoDocumentUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoPdfController extends BaseController
{
    /** @var DownloadPresupuestoDocumentUseCase */
    private $download;

    public function __construct(DownloadPresupuestoDocumentUseCase $download)
    {
        $this->download = $download;
    }

    public function __invoke(Request $request): Response
    {

        $result = $this->download->execute(
           $request->attributes->get('id', '')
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
                'Content-Type' => 'application/pdf; charset=UTF-8',
                'Content-Disposition' => 'inline',
            ]
        );

    }
}
