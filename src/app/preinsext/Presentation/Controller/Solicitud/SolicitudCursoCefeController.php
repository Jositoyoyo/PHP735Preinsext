<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Preinsext\Application\Service\Solicitud\SolicitudViewService;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeActionUseCase;
use Preinsext\Application\UseCase\Solicitud\Curso\SolicitudCursoCefeCommand;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Presentation\Controller\BaseController;
use Preinsext\Presentation\Wizard\SolicitudWizardService;
use Preinsext\Presentation\Wizard\SolicitudWizardState;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudCursoCefeController extends BaseController
{

    /** @var SolicitudViewService */
    private $view;
    /** @var SolicitudCursoCefeActionUseCase */
    private $handler;

    public function __construct(SolicitudViewService $view, SolicitudCursoCefeActionUseCase $handler)
    {
        $this->view = $view;
        $this->handler = $handler;
    }

    public function __invoke(Request $request): Response
    {
        $codnum = $this->getSessionService()->getSolCodnum();
        $solicitud = $codnum !== null ? $this->view->getSolicitud($codnum) : null;
        if ($solicitud === null) {
            $this->flashBag('danger', 'common.solicitud_no_encontrada');
            return $this->redirect('preinsext.home');
        }

        $wizard = $this->wizardServices->resolve($solicitud, SolicitudWizardState::STEP_CURSO);
        if (!$wizard->isStepAccessible()) {
            return $this->redirect($wizard->getNextRouteOrDefault('preinsext.home'));
        }
        if ($wizard->getStepRoute(SolicitudWizardState::STEP_CURSO) !== SolicitudWizardService::ROUTE_CURSO_CEFE) {
            return $this->redirect($wizard->getStepRoute(SolicitudWizardState::STEP_CURSO) ?? 'preinsext.home');
        }

        if ($request->isMethod('POST')) {
            return $this->handleActionRequest($solicitud, $request, $codnum);
        }

        return $this->handleViewRequest($solicitud);
    }

    private function handleViewRequest(Solicitud $solicitud, array $errores = []): Response
    {
        return $this->render('@preinsext/pages/solicitud/curso_cefe/index.html.twig', [
            'solicitud' => $solicitud,
            'tipoCurso' => $this->view->getTipoCurso((string) $solicitud->getTipoCodnum()),
            'cursos' => $this->view->getCursosCefe($solicitud),
            'errores' => $errores,
        ]);
    }

    private function handleActionRequest(Solicitud $solicitud, Request $request, string $codnum): Response
    {
        $cursoCodnum = $request->request->get('curso_codnum', '');
            $result = $this->handler->handle(new SolicitudCursoCefeCommand($codnum, is_string($cursoCodnum) ? $cursoCodnum : ''));
            if ($result->isSuccess()) {
                $wizard = $this->wizardServices->resolve($result->getData(), SolicitudWizardState::STEP_CURSO);
                return $this->redirect($wizard->getNextRouteOrDefault('preinsext.home'));
            }
            return $this->handleViewRequest($solicitud, [$result->getMessage()]);
    }
}
