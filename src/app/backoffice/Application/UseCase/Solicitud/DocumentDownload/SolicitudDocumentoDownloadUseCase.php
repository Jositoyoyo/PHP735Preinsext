<?php

namespace Backoffice\Application\UseCase\Solicitud\DocumentDownload;

use Base\Shared\Application\Result\Result;
use Base\Shared\Contract\FileSystem\FileCheckerInterface;
use Backoffice\Domain\Repository\Solicitud\SolicitudesDocumentacionRepositoryInterface;

class SolicitudDocumentoDownloadUseCase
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

    public function execute(string $solCodnum, string $docCodnum): Result
    {
        $solCodnum = trim($solCodnum);
        $docCodnum = trim($docCodnum);

        if ($solCodnum === '' || $docCodnum === '') 
        {
            return Result::badRequest('archivos.no_encontrado');
        }

        $documento = $this->documentos->findBySolicitudAndDocumento($solCodnum, $docCodnum);

        if (!$documento) {
            return Result::notFound('archivos.no_encontrado');
        }

        if (!$this->fileChecker->isReadableNonEmptyFile($documento->getFullPath())) {
            return Result::badRequest('archivos.no_valido');
        }

        return Result::ok($documento);
        
    }
}
