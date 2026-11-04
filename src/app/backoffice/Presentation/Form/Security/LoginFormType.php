<?php

namespace Backoffice\Presentation\Form\Security;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\MyFormType;

class LoginFormType extends MyFormType
{

    /** @var FormFactoryInterface */
    private $formFactory;

    public function __construct(FormFactoryInterface $formFactory)
    {
        $this->formFactory = $formFactory;
    }

    public function createForm($data = null): void
    {
        $this->form = $this->formFactory->create(LoginFormFactory::class, $data, []);
    }
}
