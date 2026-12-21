<?php

namespace Backoffice\Presentation\Form\Solicitud;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\FormOptionsMapper;
use Base\Shared\Presentation\Form\MyFormType;
use Backoffice\Domain\Repository\Uimp\UimpRepositoryInterface;
use Backoffice\Domain\Repository\Curso\CursoRepositoryInterface;
use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;

class SolicitudListFormType extends MyFormType
{
    
    /** @var FormFactoryInterface */
    private $formFactory;
    /** @var UimpRepositoryInterface */
    private $uimpRepository;
    /** @var CursoRepositoryInterface */
    private $cursoRepository;

    public function __construct(FormFactoryInterface $formFactory, UimpRepositoryInterface $uimpRepository, CursoRepositoryInterface $cursoRepository) 
    {
        $this->formFactory = $formFactory;
        $this->uimpRepository = $uimpRepository;
        $this->cursoRepository = $cursoRepository;
    }

    public function createForm($data = null): void
    {
        if(!$data instanceof SolicitudListCriteria)
        {
            throw new \RuntimeException("Tipo de datos no validos");
        }

        $any_anyaca = $data->getAnyoAcademico();
        $this->form = $this->formFactory->create(
            SolicitudListFormFactory::class,
            $data,
            [
                'cursos'       => FormOptionsMapper::map($this->cursoRepository->findByAnyoAcademico($any_anyaca), 'getCodnum', 'getDesces'), // clase con propiedades privados pero con getters 
                'estados_pref' => FormOptionsMapper::map($this->uimpRepository->findAllEstadosPreferencias(), 'id', 'descripcion'), //objeto tipo object
            ]
        );
    }
}
