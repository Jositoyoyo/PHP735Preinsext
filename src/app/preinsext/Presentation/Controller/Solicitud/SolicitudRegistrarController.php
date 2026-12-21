<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\ReadModel\SolicitudReadModel;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Application\UseCase\Solicitud\Registrar\SolicitudRegistrarCommand;
use Preinsext\Application\UseCase\Solicitud\Registrar\SolicitudRegistrarActionUseCase;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Entity\Documentacion;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Preinsext\Presentation\Form\Solicitud\SolicitudResumenFormType;

class SolicitudRegistrarController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudViewService */
    private $view;
    /** @var SolicitudRegistrarActionUseCase */
    private $handler;
    /** @var SolicitudResumenFormType */
    private $formType;

    public function __construct(SolicitudViewService $view, SolicitudRegistrarActionUseCase $handler, SolicitudResumenFormType $formType) 
    {
        $this->view = $view;
        $this->handler = $handler;
        $this->formType = $formType;
    }

    public function __invoke(Request $request): Response
    {
        return $request->isMethod('POST')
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

        $solDetalle = $this->view->getSolicitudDetalle($codnum);
        $tipoDocDNI = $this->view->getTipoDoc($codnum, 'doc_dni');
        $tipoDocAut = $this->view->getTipoDoc($codnum, 'doc_autorizacion');

        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_REGISTRAR
        );

        if(!$wizardState->isStepAccessible())
        {
            return $this->redirect($wizardState->getNextRouteOrDefault('preinsext.home'));
        }

        return $this->renderView(
            $solicitud, 
            $solDetalle,
            $tipoDocDNI,
            $tipoDocAut
        );
        
    }

    private function handleActionRequest(Request $request): Response
    {

        $session  = $this->getSessionService();
        $codnum   = $session->getSolCodnum();
        $idioma   = $session->getIdioma();
        $formData = $request->request->all('form');
        
        $result = $this->handler->handle(
            new SolicitudRegistrarCommand(
                $codnum,
                $idioma,
                $formData,
            )
        );

        if ($result->getStatusCode() === ResultCode::INVALID) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('preinsext.home');
        }

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST)
        {
            $errores    = $result->getData('errores');
            $solicitud  = $result->getData('solicitud');
            $solDetalle = $this->view->getSolicitudDetalle($codnum);
            $tipoDocDNI = $this->view->getTipoDoc($codnum, 'doc_dni');
            $tipoDocAut = $this->view->getTipoDoc($codnum, 'doc_autorizacion');

            return $this->renderView(
                $solicitud,
                $solDetalle,
                $tipoDocDNI,
                $tipoDocAut,
                $errores
            );
        }

        $session->refreshFromSolicitud(
            $result->getData()
        );
        
        return $this->redirect('preinsext.solicitud.resguardo');

    }

    private function renderView(Solicitud $solicitud, SolicitudReadModel $solDetalle, ?Documentacion $tipoDocDNI, ?Documentacion $tipoDocAut, array $errores = []): Response 
    {
        $this->formType->createForm($solicitud);
        $this->formType->setErrorsList($errores);

        return $this->render('@preinsext/pages/solicitud/registrar/index.html.twig', [
            'errores'    => $errores,
            'solicitud'  => $solicitud,
            'detalle'    => $solDetalle,
            'tipoDocDNI' => $tipoDocDNI,
            'tipoDocAut' => $tipoDocAut,
            'form'       => $this->formType->getForm()->createView(),
        ]);

    }
}
