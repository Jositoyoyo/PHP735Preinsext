<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;

class SolicitudResumenFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;

    public function __construct(FormFactoryInterface $formFactory)
    {
        $this->formFactory = $formFactory;
    }

    public function createForm($data = null): void
    {
        $this->form = $this->formFactory->create(SolicitudResumenFormFactory::class, $data);
    }
}
