<?php

namespace Backoffice\Presentation\Form\Tasa;

use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;

class TasaFormType extends MyFormType
{

    /** @var FormFactoryInterface */ 
    private $formFactory;

    public function __construct(FormFactoryInterface $formFactory)
    {
        $this->formFactory = $formFactory;
    }
    
    public function createForm($data = null, array $options = []): void
    {
        $this->form = $this->formFactory->create(
            TasaFormFactory::class,
            $data,
            $options
        );
    }
   
}
