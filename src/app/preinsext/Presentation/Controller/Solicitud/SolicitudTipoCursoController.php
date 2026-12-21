<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\UseCase\Solicitud\TipoCurso\SolicitudTipoCursoCommand;
use Preinsext\Application\UseCase\Solicitud\TipoCurso\SolicitudTipoCursoActionUseCase;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudTipoCursoController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudViewService */
    private $view;
    /** @var SolicitudTipoCursoActionUseCase */
    private $handler;

    public function __construct(SolicitudViewService $view, SolicitudTipoCursoActionUseCase $handler)
    {
        $this->view = $view;
        $this->handler = $handler;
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
            $this->flashBag('danger', 'common.borrador_no_encontrado');
            return $this->redirect('preinsext.home');
        }
        
        $tiposCursos = $this->view->getTipoCursos((string) $solicitud->getAnyAnyaca());

        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_TIPO_CURSO
        );
        
        if (!$wizardState->isStepAccessible())
        {
            return $this->redirect($wizardState->getNextRouteOrDefault('preinsext.home'));
        }

        return $this->render('@preinsext/pages/solicitud/tipo_curso/index.html.twig', [
            'solicitud'   => $solicitud,
            'tiposCursos' => $tiposCursos
        ]);

    }

    private function handleActionRequest(Request $request): Response
    {

        $codnum = $this->getSessionService()->getSolCodnum();
        $tipoCodnum = $request->request->get('tipo_codnum', '');
        
        $result = $this->handler->handle(
            new SolicitudTipoCursoCommand(
                $codnum, 
                $tipoCodnum
            )
        );

        if ($result->getStatusCode() === ResultCode::INVALID)
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('preinsext.home');
        }

        $solicitud = $result->getData();
        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_TIPO_CURSO
        );

        return $this->redirect($wizardState->getNextRouteOrDefault('preinsext.home'));

    }

}
