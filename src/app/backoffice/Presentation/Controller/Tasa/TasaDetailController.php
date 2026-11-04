<?php

namespace Backoffice\Presentation\Controller\Tasa;

use Backoffice\Application\UseCase\Tasa\Get\GetTasaUseCase;
use Backoffice\Presentation\Controller\BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TasaDetailController extends BaseController
{
    /** @var GetTasaUseCase */ 
    private $useCase;

    public function __construct(GetTasaUseCase $useCase)
    {
        $this->useCase = $useCase;
    }
    public function __invoke(Request $request): Response
    {
        $result = $this->useCase->execute(
            trim((string) $request->attributes->get('id', ''))
        );

        if ($result->isFailure()) 
        {
            $this->flashBag('danger', $result->getMessage());
            return $this->redirect('backoffice/tasas');
        }

        return $this->render('@backoffice/pages/tasa/detail/index.html.twig', [
            'tasa' => $result->getData()
        ]);
        
    }
}
