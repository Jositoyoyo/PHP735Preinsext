<?php

namespace Backoffice\Presentation\Controller\Presupuesto;

use Backoffice\Application\UseCase\Presupuesto\PdfPreview\PreviewPresupuestoPdfUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PresupuestoPdfPreviewController extends BaseController
{
    
    /** @var PreviewPresupuestoPdfUseCase */
    private $preview;

    public function __construct(PreviewPresupuestoPdfUseCase $preview)
    {
        $this->preview = $preview;
    }

    public function __invoke(Request $request): Response
    {
        $result = $this->preview->execute(
            trim((string) $request->attributes->get('id', ''))
        );

        if ($result->isFailure()) 
        {
            return $this->response($result->getMessage(), $result->getStatusCode());
        }

        return new Response(
            $result->getData(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Cache-Control' => 'no-store, private',
            ]
        );
    }
}
