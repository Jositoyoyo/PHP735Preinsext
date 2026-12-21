<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Backoffice\Application\UseCase\Solicitud\Update\SolicitudUpdateUpdateCommand;
use Backoffice\Application\UseCase\Solicitud\Update\SolicitudUpdateUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;

class SolicitudUpdateController extends BaseController
{

    /** @var SolicitudUpdateUseCase */
    private $UpdateUseCase;

    public function __construct(SolicitudUpdateUseCase $UpdateUseCase) 
    {
        $this->UpdateUseCase = $UpdateUseCase;
    }

    public function __invoke(Request $request): Response
    {

        $codnum  = trim((string) $request->attributes->get('codnum', ''));
        $usuario = $this->getSessionService()->getSessionData()->getNombre();
        
        $result  = $this->UpdateUseCase->execute(
            SolicitudUpdateUpdateCommand::fromArray(
                $codnum, 
                $usuario,
                $request->request->all()
            )
        );

        if ($result->getStatusCode() !== ResultCode::OK) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/solicitudes/gestionar', ['codnum' => $codnum]);
        }

        $this->flashBag('success', 'app.solicitudes.form.messages.saved');
        return $this->redirect('backoffice/solicitudes/gestionar', ['codnum' => $codnum]);

    }


}
