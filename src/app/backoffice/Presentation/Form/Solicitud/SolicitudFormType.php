<?php

namespace Backoffice\Presentation\Form\Solicitud;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\MyFormType;
use Base\Shared\Presentation\Form\FormOptionsMapper;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;

class SolicitudFormType extends MyFormType
{
    /** @var FormFactoryInterface */
    private $formFactory;

    /** @var UimpRepositoryInterface */
    private $uimpRepository;

    public function __construct(
        FormFactoryInterface $formFactory,
        UimpRepositoryInterface $uimpRepository
    ) {
        $this->formFactory = $formFactory;
        $this->uimpRepository = $uimpRepository;
    }

    public function createForm($data = null): void
    {
        $this->form = $this->formFactory->create(
            SolicitudFormFactory::class,
            $data,
            [
                'estados_pref' => FormOptionsMapper::map($this->uimpRepository->findAllEstadosPreferencias(), 'descripcion', 'id'),
            ]
        );
    }
}
