<?php

namespace Preinsext\Presentation\Form\Referencia;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\MyFormType;

class ReferenciaFormType extends MyFormType
{

    /** @var FormFactoryInterface */
    private $formFactory;

    public function __construct(FormFactoryInterface $formFactory)
    {
        $this->formFactory = $formFactory;
    }

    public function createForm($data = null) : void
    {
        $this->form = $this->formFactory->create(ReferenciaFormFactory::class, $data);
    }
}
