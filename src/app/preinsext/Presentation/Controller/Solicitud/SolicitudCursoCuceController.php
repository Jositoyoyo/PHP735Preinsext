<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Base\Shared\Application\Result\ResultCode;
use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCuceCommand;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCuceActionUseCase;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudCursoCuceController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudViewService */
    private $view;
    /** @var SolicitudCursoCuceActionUseCase */
    private $handler;

    public function __construct(SolicitudViewService $view, SolicitudCursoCuceActionUseCase $handler)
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

        $codnum       = $this->getSessionService()->getSolCodnum();
        if (!$solicitud = $this->view->getSolicitud($codnum))
        {
            $this->flashBag('danger', 'common.solicitud_no_encontrada');
            return $this->redirect('preinsext.home');
        }

        $wizardState = $this->wizardServices->resolve(
            $solicitud,
            SolicitudWizardState::STEP_CURSO
        );

        if (!$wizardState->isStepAccessible())
        {
            return $this->redirect($wizardState->getNextRouteOrDefault('preinsext.home'));
        }
        if ($wizardState->getStepRoute(SolicitudWizardState::STEP_CURSO) !== SolicitudWizardService::ROUTE_CURSO_CUCE) {
            return $this->redirect($wizardState->getStepRoute(SolicitudWizardState::STEP_CURSO) ?? 'preinsext.home');
        }
        $tipo = $this->view->getTipoCurso((string) $solicitud->getTipoCodnum());
        if ($tipo === null || !$tipo->isActivo() || $tipo->getTipoCodalf() !== '51' || !$solicitud->getAnyAnyaca()
            || $tipo->getAnyAnyaca() !== $solicitud->getAnyAnyaca()) {
            $this->flashBag('danger', 'common.tipo_curso_no_encontrado');
            return $this->redirect('preinsext.solicitud.tipo-curso');
        }
        $cursos = $this->view->getCursosCuce((string) $solicitud->getAnyAnyaca());
        $cursosPorMes = $this->view->getCursosPorMes($cursos);
        $total = count($cursos);

        return $this->renderView(
            $solicitud,
            $cursosPorMes,
            $total
        );

    }

    private function handleActionRequest(Request $request): Response
    {

        $codnum      = $this->getSessionService()->getSolCodnum();
        $cursoCodnum = $request->request->get('curso_codnum', '');
        $otraFecha   = $request->request->get('otra_fecha', '');
        $otraFini    = $request->request->get('otra_fini', '');
        $otraFfin    = $request->request->get('otra_ffin', '');

        $result = $this->handler->handle(
            new SolicitudCursoCuceCommand(
                $codnum,
                $cursoCodnum,
                $otraFecha,
                $otraFini,
                $otraFfin
            )
        );

        if ($result->getStatusCode() === ResultCode::INVALID)
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('preinsext.home');
        }

        if ($result->getStatusCode() === ResultCode::BAD_REQUEST)
        {
            
            $solicitud    = $result->getData('solicitud');
            $errores      = $result->getData('errores');
            $cursos       = $this->view->getCursosCuce((string) $solicitud->getAnyAnyaca());
            $cursosPorMes = $this->view->getCursosPorMes($cursos);
            $total        = count($cursos);
            
            return $this->renderView(
                $solicitud,
                $cursosPorMes,
                $total,
                $errores
            );
            
        }

        $solicitud   = $result->getData();
        $wizardState = $this->wizardServices->resolve(
            $solicitud, 
            SolicitudWizardState::STEP_CURSO
        );

        return $this->redirect($wizardState->getNextRoute());
        
    }

    private function renderView(Solicitud $solicitud, array $cursosPorMes, int $total, array $errores = []): Response 
    {
        return $this->render('@preinsext/pages/solicitud/curso_cuce/index.html.twig', [
            'errores'      => $errores,
            'solicitud'    => $solicitud,
            'cursosPorMes' => $cursosPorMes,
            'total'        => $total
        ]);
    }
}
