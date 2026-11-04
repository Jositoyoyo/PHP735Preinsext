<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Application\UseCase\Solicitud\Alojamiento\SolicitudAlojamientoActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Alojamiento\SolicitudAlojamientoCommand;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Preinsext\Presentation\Form\Solicitud\SolicitudAlojamientoFormType;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudAlojamientoController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudViewService */
    private $view;
    /** @var SolicitudAlojamientoActionUseCase */
    private $handler;
    /** @var SolicitudAlojamientoFormType */
    private $formType;

    public function __construct(SolicitudViewService $view, SolicitudAlojamientoActionUseCase $handler, SolicitudAlojamientoFormType $formType)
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

        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_ALOJAMIENTO
        );

        if (!$wizardState->isStepAccessible())
        {
            return $this->redirect($wizardState->getNextRouteOrDefault('preinsext.home'));
        }

        return $this->renderView($solicitud);
        
    }

    private function handleActionRequest(Request $request): Response
    {

        $result = $this->handler->handle(
            new SolicitudAlojamientoCommand(
                $request->request->all('form'),
                $this->getSessionService()->getSolCodnum()
            )
        );

        if ($result->getStatusCode() === ResultCode::INVALID)
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('preinsext.home');
        }

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST)
        {
            $errores   = $result->getData('errores');
            $solicitud = $result->getData('solicitud');
            return $this->renderView($solicitud, $errores);
        }

        $solicitud = $result->getData();
        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_ALOJAMIENTO
        );

        return $this->redirect($wizardState->getNextRoute());

    }

    private function renderView(Solicitud $solicitud, array $errores = []): Response 
    {
        $this->formType->createForm($solicitud);
        $this->formType->setErrorsList($errores);

        return $this->render('@preinsext/pages/solicitud/alojamiento/index.html.twig', [
            'solicitud' => $solicitud,
            'errores'   => $errores,
            'form'      => $this->formType->getForm()->createView(),
        ]);

    }
}
