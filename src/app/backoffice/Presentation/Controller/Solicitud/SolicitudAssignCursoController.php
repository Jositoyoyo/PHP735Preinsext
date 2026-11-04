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
        
        $payload = $request->toArray();

        $result = $this->assignCurso->execute(
            $request->attributes->get('codnum', ''),
            $payload['cursoCodalf'] ?? null
        );

        if ($result->isSuccess()) {
            return $this->jsonResponse(['success' => true]);
        }

        $status = $result->getMessage() === 'app.solicitudes.form.messages.curso_ambiguous'
            ? Response::HTTP_CONFLICT
            : $result->getStatusCode();

        return $this->jsonResponse([
            'success' => false,
            'message' => $this->translator($result->getMessage()),
        ], $status);
    }
}
