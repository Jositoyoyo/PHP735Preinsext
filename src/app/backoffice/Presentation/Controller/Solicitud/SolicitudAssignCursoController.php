<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Backoffice\Application\UseCase\Solicitud\AssignCurso\AssignSolicitudCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudAssignCursoController extends BaseController
{
    /** @var AssignSolicitudCursoUseCase */
    private $assignCurso;

    public function __construct(AssignSolicitudCursoUseCase $assignCurso)
    {
        $this->assignCurso = $assignCurso;
    }

    public function __invoke(Request $request): Response
    {
        
        $payload = json_decode($request->getContent(), true);
        $cursoCodnum = is_array($payload) && isset($payload['cursoCodnum']) && is_string($payload['cursoCodnum'])
            ? $payload['cursoCodnum'] : null;

        $result = $this->assignCurso->execute(
            $request->attributes->get('codnum', ''),
            $cursoCodnum
        );

        if ($result->isSuccess()) {
            return $this->jsonResponse(['success' => true]);
        }

        return $this->jsonResponse([
            'success' => false, 
            'message' => $this->translator($result->getMessage())], 
            $result->getStatusCode()
        );

    }
}
