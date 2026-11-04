<?php

namespace Backoffice\Presentation\Form\Solicitud;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Backoffice\Application\UseCase\Solicitud\Criteria\SolicitudListCriteria;

class SolicitudListFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder->add('any_anyaca', HiddenType::class, [
            'required' => false,
            'property_path' => 'anyoAcademico',
        ]);

        $builder->add('id_estado', ChoiceType::class, [
            'label' => 'app.solicitudes.filters.id_estado',
            'required' => false,
            'property_path' => 'idEstado',
            'choices' => $options['estados_pref'],
            'placeholder' => 'app.solicitudes.filters.all_estados',
            'attr' => [
                'class' => 'form-select',
            ],
        ]);

        $builder->add('curso_codnum', ChoiceType::class, [
            'label' => 'app.solicitudes.filters.curso',
            'required' => false,
            'property_path' => 'cursoCodnum',
            'choices' => $options['cursos'],
            'placeholder' => 'app.solicitudes.filters.all_cursos',
            'attr' => [
                'class' => 'form-select',
            ],
        ]);

        $builder->add('texto', SearchType::class, [
            'label' => 'app.solicitudes.filters.texto',
            'required' => false,
            'attr' => [
                'class' => 'form-control',
            ],
        ]);

        $builder->add('fecha_desde', DateType::class, [
            'widget' => 'single_text',
            'label' => 'app.solicitudes.filters.fecha_desde',
            'required' => false,
            'property_path' => 'fechaDesde',
            'attr' => [
                'class' => 'form-control',
            ],
        ]);

        $builder->add('fecha_hasta', DateType::class, [
            'widget' => 'single_text',
            'label' => 'app.solicitudes.filters.fecha_hasta',
            'required' => false,
            'property_path' => 'fechaHasta',
            'attr' => [
                'class' => 'form-control',
            ],
        ]);


    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'cursos' => [],
            'estados_pref' => [],
            'csrf_protection' => false,
            'data_class' => SolicitudListCriteria::class,
            'method' => 'GET',
            'translation_domain' => 'messages',
        ]);

        $resolver->setDefined(['cursos', 'estados_pref']);
        $resolver->setAllowedTypes('cursos', 'array');
        $resolver->setAllowedTypes('estados_pref', 'array');
    }

    public function getBlockPrefix(): string
    {
        return '';
    }
}
