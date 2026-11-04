<?php

namespace Backoffice\Presentation\Controller\Curso;

use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsCommand;
use Backoffice\Application\UseCase\Curso\ImportPlanesPreins\ImportPlanesPreinsUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CursoImportPlanesPreinsController extends BaseController
{
    
    /** @var ImportPlanesPreinsUseCase */
    private $importarPlanesPreinsUseCase;

    public function __construct(ImportPlanesPreinsUseCase $importarPlanesPreinsUseCase)
    {
        $this->importarPlanesPreinsUseCase = $importarPlanesPreinsUseCase;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.cursos.messages.forbidden');
            return $this->redirect('backoffice/cursos');
        }

        $periodoCodnum = trim((string) $request->attributes->get('periodoCodnum', ''));
        if ($periodoCodnum <= 0) {
            $this->flashBag('danger', 'backoffice.periodos.messages.not_found');
            return $this->redirect('backoffice/cursos');
        }

        $result = $this->importarPlanesPreinsUseCase->execute(new ImportPlanesPreinsCommand($periodoCodnum));
        if ($result->getStatusCode() !== ResultCode::OK) {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/cursos');
        }

        $data = (array) $result->getData();
        $message = $this->translator('backoffice.periodos.messages.imported', [
            '%created%' => (string) ($data['created'] ?? 0),
            '%skipped%' => (string) ($data['skipped'] ?? 0),
        ]);
        $this->flashBag('success', $message);

        return $this->redirect('backoffice/cursos');
    }
}
