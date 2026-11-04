<?php

namespace Preinsext\Presentation\Controller\Referencia;

use Symfony\Component\HttpFoundation\Response;
use Preinsext\Application\UseCase\Referencia\Recordar\ReferenciaRecordarUseCase;

class ReferenciaRecodarController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var ReferenciaRecordarUseCase */
    private $recordarUseCase;

    public function __construct(ReferenciaRecordarUseCase $recordarUseCase)
    {
        $this->recordarUseCase = $recordarUseCase;
    }

    public function __invoke() : Response
    {

        $session = $this->getSessionService();

        if($session->getReferenciaRecordar())
        {
            return $this->jsonResponse($this->translator('referencia.ya_enviada'));
        }

        $result = $this->recordarUseCase->handle(
            $session->getTipodoc(), 
            $session->getNumdoc()
        );

        if (!$result->isSuccess())
        {
            return $this->jsonResponse($this->translator($result->getMessage()));
        }

        $session->setReferenciaRecordar(true);
        return $this->jsonResponse($this->translator('referencia.enviada'));

    }
}
