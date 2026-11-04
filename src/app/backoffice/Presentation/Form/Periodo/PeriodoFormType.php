<?php

namespace Backoffice\Presentation\Form\Periodo;

use Base\Shared\Presentation\Form\MyFormType;
use Symfony\Component\Form\FormFactoryInterface;

class PeriodoFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;

    public function __construct(FormFactoryInterface $formFactory)
    {
        $this->formFactory = $formFactory;
    }

    public function createForm($data = null): void
    {
        $this->form = $this->formFactory->create(PeriodoFormFactory::class, $data, []);
    }
}
