<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionCommand;
use Preinsext\Application\UseCase\Solicitud\Documentacion\SolicitudDocumentacionActionUseCase;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Preinsext\Presentation\Form\Solicitud\SolicitudDocumentacionFormType;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Entity\Documentacion;

class SolicitudDocumentationController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudViewService */
    private $view;
    /** @var SolicitudDocumentacionActionUseCase */
    private $handler;
    /** @var SolicitudDocumentacionFormType */
    private $formType;

    public function __construct(SolicitudViewService $view, SolicitudDocumentacionActionUseCase $handler, SolicitudDocumentacionFormType $formType)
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

        $codnum     = $this->getSessionService()->getSolCodnum();
        $tipoDocDNI = $this->view->getTipoDoc($codnum, 'doc_dni');
        $tipoDocAut = $this->view->getTipoDoc($codnum, 'doc_autorizacion');

        if (!$solicitud = $this->view->getSolicitud($codnum))
        {
            $this->flashBag('danger', 'common.solicitud_no_encontrada');
            return $this->redirect('preinsext.home');
        }

        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_DOCUMENTACION
        );

        if (!$wizardState->isStepAccessible())
        {
            return $this->redirect($wizardState->getNextRouteOrDefault('preinsext.home'));
        }
        
        return $this->renderView(
            $solicitud,
            $tipoDocDNI,
            $tipoDocAut
        );

    }

    private function handleActionRequest(Request $request): Response
    {

        $codnum = $this->getSessionService()->getSolCodnum();
        $numdoc = $this->getSessionService()->getNumdoc();
        $tmpDir = $this->config['tmp_upload_dir'] . DIRECTORY_SEPARATOR . $numdoc . '.' . $codnum;

        $result  = $this->handler->handle(
            new SolicitudDocumentacionCommand(
                $codnum, 
                $tmpDir, 
                $request->request->all('form'),
                $request->files->get('form', array())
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
            $tipoDocDNI = $this->view->getTipoDoc($codnum, 'doc_dni');
            $tipoDocAut = $this->view->getTipoDoc($codnum, 'doc_autorizacion');

            return $this->renderView(
                $solicitud,
                $tipoDocDNI,
                $tipoDocAut,
                $errores
            );

        }

        $solicitud   = $result->getData();
        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_DOCUMENTACION
        );

        return $this->redirect($wizardState->getNextRoute());
        
    }

    private function renderView(Solicitud $solicitud, ?Documentacion $tipoDocDNI, ?Documentacion $tipoDocAut, array $errores = []): Response 
    {

        $this->formType->createForm($solicitud);
        $this->formType->setErrorsList($errores);

        return $this->render('@preinsext/pages/solicitud/documentacion/index.html.twig', [
            'errores'    => $errores,
            'form'       => $this->formType->getForm()->createView(),
            'solicitud'  => $solicitud,
            'tipoDocDNI' => $tipoDocDNI,
            'tipoDocAut' => $tipoDocAut
            ]);
    }
}
