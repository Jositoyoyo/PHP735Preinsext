<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailViewDataReadModel;
use Backoffice\Application\UseCase\Solicitud\Get\GetSolicitudGetUseCase;
use Backoffice\Application\UseCase\Solicitud\AssignCurso\AssignSolicitudCursoUseCase;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailReadModel;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Solicitud\SolicitudFormType;
use Base\Shared\Application\Result\ResultCode;

class SolicitudFormController extends BaseController
{

    /** @var GetSolicitudGetUseCase */
    private $getSolicitudDetailUseCase;
    /** @var SolicitudFormType */
    private $gestionFormType;
    /** @var AssignSolicitudCursoUseCase */
    private $assignCurso;

    public function __construct(GetSolicitudGetUseCase $getSolicitudDetailUseCase, SolicitudFormType $gestionFormType, AssignSolicitudCursoUseCase $assignCurso)
    {
        $this->getSolicitudDetailUseCase = $getSolicitudDetailUseCase;
        $this->gestionFormType = $gestionFormType;
        $this->assignCurso = $assignCurso;
    }

    public function __invoke(Request $request): Response
    {

        $result = $this->getSolicitudDetailUseCase->execute(
            $request->attributes->get('codnum', '')
        );

        if ($result->getStatusCode() !== ResultCode::OK) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/solicitudes');
        }

        /** @var SolicitudDetailViewDataReadModel $viewData */
        $viewData = $result->getData();
        
        $this->gestionFormType->createForm(
            $viewData->getGestionFormData()
        );

        $solicitud = $viewData->getSolicitud();

        return $this->render('@backoffice/pages/solicitud/form/index.html.twig', [
            'documentos'       => $viewData->getDocumentos(),
            'solicitud'        => $solicitud,
            'availableCourses' => $this->availableCourses($solicitud),
            'hasRecibos'       => $viewData->hasRecibos(),
            'gestionForm'      => $this->gestionFormType->getForm()->createView(),
        ]);
        
    }

    private function availableCourses(SolicitudDetailReadModel $solicitud) : array
    {
        $availableCourses = [];
        if ($solicitud->getOtraFechaInicio() !== null && $solicitud->getOtraFechaFin()) {
            $availableCourses = $this->assignCurso->availableCourses($solicitud->getAnyoAcademico(), $solicitud->getTipoCursoCodnum());
        }
        return $availableCourses;
    }

}
