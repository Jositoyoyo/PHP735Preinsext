<?php

namespace Preinsext\Presentation\Controller\Home;

use Symfony\Component\HttpFoundation\Response;
use Preinsext\Application\Abstractions\Repository\SolicitudCursoRepositoryInterface;
use Preinsext\Domain\Repository\SolicitudRepositoryInterface;

class HomeController extends \Preinsext\Presentation\Controller\BaseController
{

    /** @var SolicitudCursoRepositoryInterface */
    private $solicitudCursoRepository;
    /** @var SolicitudRepositoryInterface */
    private $solicitudRepository;

    public function __construct(SolicitudCursoRepositoryInterface $solicitudCursoRepository, SolicitudRepositoryInterface $solicitudRepository)
    {
        $this->solicitudCursoRepository = $solicitudCursoRepository;
        $this->solicitudRepository = $solicitudRepository;
    }

    public function __invoke(): Response
    {

        $session = $this->getSessionService();
        $tipoDoc = $session->getTipoDoc();
        $numDoc  = $session->getNumDoc();

        $solicitudes = $this->solicitudCursoRepository->findByNoBorradorByTipoDocNumDoc($tipoDoc, $numDoc);
        $solBorrador = $this->solicitudRepository->findOneBorradorByTipoDocNumDoc($tipoDoc, $numDoc);

        return $this->render('@preinsext/pages/home/index.html.twig', [
            'solicitudes' => $solicitudes,
            'solBorrador' => $solBorrador
        ]);

    }
}
