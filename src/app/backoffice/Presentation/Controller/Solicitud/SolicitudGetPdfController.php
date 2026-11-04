<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailViewDataReadModel;
use Backoffice\Application\UseCase\Solicitud\Get\GetSolicitudGetUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Dompdf\Dompdf;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudGetPdfController extends BaseController
{
    
    /** @var GetSolicitudGetUseCase */
    private $imprimirSolicitudPdfUseCase;

    public function __construct(GetSolicitudGetUseCase $imprimirSolicitudPdfUseCase)
    {
        $this->imprimirSolicitudPdfUseCase = $imprimirSolicitudPdfUseCase;
    }

    public function __invoke(Request $request): Response
    {
       
        $result = $this->imprimirSolicitudPdfUseCase->execute(
            $request->attributes->get('codnum', '')
        );

        if ($result->getStatusCode() !== ResultCode::OK) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/solicitudes');
        }

        /** @var SolicitudDetailViewDataReadModel $viewData */
        $viewData  = $result->getData();
        $solicitud = $viewData->getSolicitud();
        $template  = '@backoffice/pages/solicitud/pdf/index.html.twig';
        $context   = ['viewData' => $viewData, 'solicitud' => $solicitud];

        if ($request->query->get('html') === 'S') 
        {
            return $this->render($template, $context);
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml($this->renderHtml($template, $context));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response(
            $dompdf->output(), 
            Response::HTTP_OK, 
            [
            'Content-Type' => 'application/pdf;',
            'Content-Disposition' => 'inline',
            ]
        );
    }

}
