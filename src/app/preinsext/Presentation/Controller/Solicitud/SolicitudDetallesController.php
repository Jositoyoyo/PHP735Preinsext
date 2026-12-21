<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;

class SolicitudDetallesController extends \Base\Shared\Presentation\Controller\WebController
{
    
    /** @var SolicitudViewService */
    private $view;

    public function __construct(SolicitudViewService $view)
    {
        $this->view = $view;
    }

    public function __invoke(Request $request): Response
    {
        
        $codnum     = $request->attributes->get('codnum', '');
        $tipoDocDNI = $this->view->getTipoDoc($codnum, 'doc_dni');
        $tipoDocAut = $this->view->getTipoDoc($codnum, 'doc_autorizacion');

        if(!$solicitud = $this->view->getSolicitudDetalle($codnum))
        {
            $this->flashBag('danger', 'item_no_encontrado');
            return $this->redirect('preinsext.home');
        }

        return $this->render('@preinsext/pages/solicitud/detalles/index.html.twig', [
            'solicitud'  => $solicitud,
            'tipoDocDNI' => $tipoDocDNI,
            'tipoDocAut' => $tipoDocAut
        ]);

    }
}