<?php

namespace Backoffice\Presentation\Controller\TipoCurso;

use Backoffice\Application\UseCase\TipoCurso\Close\CloseTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Close\CloseTipoCursoUseCase;
use Backoffice\Application\UseCase\TipoCurso\Open\OpenTipoCursoCommand;
use Backoffice\Application\UseCase\TipoCurso\Open\OpenTipoCursoUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Base\Shared\Application\Result\ResultCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TipoCursoToggleActiveController extends BaseController
{
    /** @var OpenTipoCursoUseCase */
    private $openTipoCursoUseCase;

    /** @var CloseTipoCursoUseCase */
    private $closeTipoCursoUseCase;

    public function __construct(
        OpenTipoCursoUseCase $openTipoCursoUseCase,
        CloseTipoCursoUseCase $closeTipoCursoUseCase
    ) {
        $this->openTipoCursoUseCase = $openTipoCursoUseCase;
        $this->closeTipoCursoUseCase = $closeTipoCursoUseCase;
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->getSessionService()->getSessionData()->isSuperUser()) {
            $this->flashBag('danger', 'backoffice.tipos_curso.messages.forbidden');
            return $this->redirect('backoffice/tipos_curso');
        }

        $codnum = (string) $request->attributes->get('codnum', '');
        $action = (string) $request->attributes->get('action', '');

        $result = $action === 'activar'
            ? $this->openTipoCursoUseCase->execute(new OpenTipoCursoCommand($codnum))
            : $this->closeTipoCursoUseCase->execute(new CloseTipoCursoCommand($codnum));

        if ($result->getStatusCode() === ResultCode::OK) {
            $this->flashBag('success', $action === 'activar' ? 'backoffice.tipos_curso.messages.activated' : 'backoffice.tipos_curso.messages.deactivated');
        } else {
            $this->flashBag('danger', $result->getMessage());
        }

        return $this->redirect('backoffice/tipos_curso');
    }
}
