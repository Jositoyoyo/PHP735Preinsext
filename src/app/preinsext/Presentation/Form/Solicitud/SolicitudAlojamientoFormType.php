<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Base\Shared\Presentation\Form\FormOptionsMapper;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleUimpRepository;

class SolicitudAlojamientoFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;
    /** @var OracleUimpRepository*/
    private $uimpRepository;

    public function __construct(FormFactoryInterface $formFactory, OracleUimpRepository $uimpRepository)
    {
        $this->formFactory = $formFactory;
        $this->uimpRepository = $uimpRepository;
    }

    public function createForm($data = null) : void
    {
        $this->form = $this->formFactory->create(SolicitudAlojamientoFormFactory::class, $data, [
            'tiposAlojamientos' => FormOptionsMapper::map($this->uimpRepository->findAllAlojamiento(), 'tipo', 'descripcion'),
        ]);
    }

}
