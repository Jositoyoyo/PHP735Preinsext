<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\FormOptionsMapper;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleUimpRepository;
use Base\Shared\Presentation\Form\MyFormType;

class SolicitudDetallesFormType extends MyFormType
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
        $this->form = $this->formFactory->create(
            SolicitudDetallesFormFactory::class,
            $data,
            [
                'tiposDocumentos' => FormOptionsMapper::map($this->uimpRepository->findTiposDocumentoActivos(), 'tipodoc', 'descripcion'),
                'nivelesEspanol' => FormOptionsMapper::map($this->uimpRepository->findAllInformacionByCodalf('ESP_NIVEL'), 'valor', 'descripcion'),
                'justiEstudio'   => FormOptionsMapper::map($this->uimpRepository->findAllInformacionByCodalf('ESP_ESTUDIO'), 'valor', 'descripcion'),
                'tiempoEstudio'  => FormOptionsMapper::map($this->uimpRepository->findAllInformacionByCodalf('ESP_TIEMPO'), 'valor', 'descripcion'),
                'comoConoce'     => FormOptionsMapper::map($this->uimpRepository->findAllInformacionByCodalf('ESP_CONOCE'), 'valor', 'descripcion'),
                'paises'         => FormOptionsMapper::map($this->uimpRepository->findAllPaises(), 'codalf', 'nombre'),
                'nacionalidades' => FormOptionsMapper::map($this->uimpRepository->findAllNacionalidades(), 'codalf', 'nombre'),
                'sexos'          => FormOptionsMapper::map($this->uimpRepository->findAllSexos(), 'codalf', 'descripcion'),
                'metodosPago'    => FormOptionsMapper::map($this->uimpRepository->findAllMetodosPago(), 'codalf', 'descripcion'),
                'tiposAlojamientos' => FormOptionsMapper::map($this->uimpRepository->findAllAlojamiento(), 'tipo', 'descripcion'),
            ]
        );
    }
}
