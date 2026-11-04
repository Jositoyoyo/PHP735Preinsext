<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Backoffice\Application\ReadModel\Solicitud\SolicitudHistorialItemReadModel;
use Backoffice\Application\UseCase\Solicitud\Historial\SolicitudHistorialListUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SolicitudHistorialListController extends BaseController
{

    /** @var SolicitudHistorialListUseCase */
    private $listUseCase;

    public function __construct(SolicitudHistorialListUseCase $listUseCase)
    {
        $this->listUseCase = $listUseCase;
    }

    public function __invoke(Request $request): Response
    {

        $result = $this->listUseCase->execute(trim((string) $request->attributes->get('codnum', '')));

        if ($result->getStatusCode() !== ResultCode::OK) 
        {
            return $this->jsonResponse([
                'success' => false,
                'message' => $this->translator($result->getMessage()),
            ], Response::HTTP_BAD_REQUEST);
        }

        return $this->jsonResponse([
            'success' => true,
            'items'   => $this->serializeLogs($result->getData()),
        ]);

    }

    private function serializeLogs(array $logs): array
    {
        $items = [];
        foreach ($logs as $log) 
        {
            if (!$log instanceof SolicitudHistorialItemReadModel) {
                continue;
            }

            $fecha = $log->getFecha();
            $items[] = [
                'codnum' => $log->getCodnum(),
                'falta' => $fecha ? $fecha->format('d/m/Y') : '',
                'estadoAnterior' => $log->getEstadoAnteriorNombre() ?: ($log->getEstadoAnterior() ?: ''),
                'estadoNuevo' => $log->getEstadoNuevoNombre() ?: ($log->getEstadoNuevo() ?: ''),
                'usuario' => $log->getUsuario() ?: '',
                'observaciones' => $log->getObservaciones() ?: '',
            ];
        }

        return $items;
    }
}
