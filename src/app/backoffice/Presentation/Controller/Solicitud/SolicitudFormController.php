<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\ReadModel\Solicitud\SolicitudDetailViewDataReadModel;
use Backoffice\Application\UseCase\Solicitud\Get\GetSolicitudGetUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Backoffice\Presentation\Form\Solicitud\SolicitudFormType;
use Base\Shared\Application\Result\ResultCode;

class SolicitudFormController extends BaseController
{

    /** @var GetSolicitudGetUseCase */
    private $getSolicitudDetailUseCase;
    /** @var SolicitudFormType */
    private $gestionFormType;

    public function __construct(GetSolicitudGetUseCase $getSolicitudDetailUseCase, SolicitudFormType $gestionFormType)
    {
        $this->getSolicitudDetailUseCase = $getSolicitudDetailUseCase;
        $this->gestionFormType = $gestionFormType;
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

        return $this->render('@backoffice/pages/solicitud/form/index.html.twig', [
            'documentos'  => $viewData->getDocumentos(),
            'solicitud'   => $viewData->getSolicitud(),
            'hasRecibos'  => $viewData->hasRecibos(),
            'gestionForm' => $this->gestionFormType->getForm()->createView(),
        ]);
        
    }

}
