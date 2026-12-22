<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Presentation\Pdf\DompdfWrapper;
use Preinsext\Presentation\Pdf\createPDFName;

class SolicitudResguardoController extends \Preinsext\Presentation\Controller\BaseController
{
    
    /** @var SolicitudViewService */
    private $view;
    /** @var DompdfWrapper */
    private $pdf;

    public function __construct(SolicitudViewService $view, DompdfWrapper $pdf)
    {
        $this->view = $view;
        $this->pdf = $pdf;
    }

    public function __invoke(Request $request): Response
    {
        return $request->query->get('download') === 'S'
            ? $this->handleActionRequest($request)
            : $this->handleViewRequest();
    }

    private function handleViewRequest(): Response
    {

        $codnum = $this->getSessionService()->getSolCodnum();

        if (!$solicitud = $this->view->getSolicitud($codnum)) 
        {
            $this->flashBag('danger', 'common.solicitud_no_encontrada');
            return $this->redirect('preinsext.home');
        }

        return $this->render('@preinsext/pages/solicitud/resguardo/informacion/index.html.twig', [
            'solicitud' => $solicitud,
        ]);

    }

    private function handleActionRequest(Request $request): Response
    {

        $codnum = $this->getSessionService()->getSolCodnum();
        if (!$solicitudReadModel = $this->view->getSolicitudDetalle($codnum)) 
        {
            $this->flashBag('danger', 'common.solicitud_no_encontrada');
            return $this->redirect('preinsext.home');
        }

        $viewData = [
            'SolicitudReadModel' => $solicitudReadModel,
            'tipoDocDNI' => $this->view->getTipoDoc($codnum, 'doc_dni'),
            'tipoDocAut' => $this->view->getTipoDoc($codnum, 'doc_autorizacion'),
        ];

        if ($request->query->get('html') === 'S') 
        {
            return $this->render('@preinsext/pages/solicitud/resguardo/pdf/index.html.twig', $viewData);
        }

        $html = $this->renderHtml('@preinsext/pages/solicitud/resguardo/pdf/index.html.twig', $viewData);

        return $this->pdf->createDownloadResponse(
            $html, 
            createPDFName::createFromSolicitudReadModel($solicitudReadModel)
        );

    }

}
