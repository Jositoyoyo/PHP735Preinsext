<?php

namespace Backoffice\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Base\Shared\Application\Result\ResultCode;
use Backoffice\Application\UseCase\Solicitud\DocumentDownload\SolicitudDocumentoDownloadUseCase;

class SolicitudDocumentoDownloadController extends \Base\Shared\Presentation\Controller\WebController
{
    /** @var SolicitudDocumentoDownloadUseCase */
    private $descargarDocumentoUseCase;

    public function __construct(SolicitudDocumentoDownloadUseCase $descargarDocumentoUseCase)
    {
        $this->descargarDocumentoUseCase = $descargarDocumentoUseCase;
    }

    public function __invoke(Request $request): Response
    {
        $result = $this->descargarDocumentoUseCase->execute(
            $request->attributes->get('sol_codnum', ''),
            $request->attributes->get('doc_codnum', '')
        );

        if ($result->getStatusCode() !== ResultCode::OK) 
        {
            return $this->response($result->getMessage(), $result->getStatusCode());
        }

        $document = $result->getData();
        $path     = $document->getFullPath();
        $response = new BinaryFileResponse($path);
        $response->headers->set('Content-Type', mime_content_type($path));

        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            $document->getFileName()
        );

        return $response;
    }
}
