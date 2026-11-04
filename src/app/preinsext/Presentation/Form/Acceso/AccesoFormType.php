<?php

namespace Preinsext\Presentation\Form\Acceso;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\FormOptionsMapper;
use Base\Shared\Presentation\Form\MyFormType;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleUimpRepository;

class AccesoFormType extends MyFormType
{

    /** @var FormFactoryInterface */
    private $formFactory;
    /** @var OracleUimpRepository */
    private $uimpRepository;

    public function __construct(FormFactoryInterface $formFactory, OracleUimpRepository $uimpRepository)
    {
        $this->formFactory = $formFactory;
        $this->uimpRepository = $uimpRepository;
    }

    public function createForm($data = null): void
    {
        $this->form = $this->formFactory->create(AccesoFormFactory::class, $data, [
            'tiposDocumentos' => FormOptionsMapper::map($this->uimpRepository->findTiposDocumentoActivos(), 'tipodoc', 'descripcion'),
        ]);
    }
}
