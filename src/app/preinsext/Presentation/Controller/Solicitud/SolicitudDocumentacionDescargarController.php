<?php

namespace Preinsext\Presentation\Controller\Solicitud;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Base\Shared\Contract\FileSystem\FileCheckerInterface;
use Preinsext\Domain\Repository\SolicitudesDocumentacionRepositoryInterface;

class SolicitudDocumentacionDescargarController extends \Base\Shared\Presentation\Controller\WebController
{
    
    /** @var SolicitudesDocumentacionRepositoryInterface */
    private $documentos;
    /** @var FileCheckerInterface */
    private $fileChecker;

    public function __construct(SolicitudesDocumentacionRepositoryInterface $documentos, FileCheckerInterface $fileChecker) 
    {
        $this->documentos = $documentos;
        $this->fileChecker = $fileChecker;
    }

    public function __invoke(Request $request): Response
    {

        $sol_codnum = $request->attributes->get('sol_codnum', '');
        $doc_codnum = $request->attributes->get('doc_codnum', '');
        
        if (!$documento = $this->documentos->findBySolicitudAndDocumento($sol_codnum, $doc_codnum)) 
        {
            return $this->response('archivos.no_encontrado', Response::HTTP_NOT_FOUND);
        }

        $path = $documento->getFullPath();

        if (!$this->fileChecker->isReadableNonEmptyFile($path)) 
        {
            return $this->response('archivos.no_valido', Response::HTTP_BAD_REQUEST);
        }

        $response = new BinaryFileResponse($path);
        $response->headers->set('Content-Type', mime_content_type($path));

        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            $documento->getFileName()
        );

        return $response;

    }
}
