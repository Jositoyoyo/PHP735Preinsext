<?php

namespace Backoffice\Presentation\Form\Solicitud;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SolicitudFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (count($options['estados_pref']) > 0) {
            $builder->add('id_estado', ChoiceType::class, [
                'label' => 'app.solicitudes.form.editable.estado',
                'required' => true,
                'choices' => array_flip($options['estados_pref']),
                'placeholder' => 'app.solicitudes.form.editable.select_status',
                'attr' => [
                    'class' => 'form-select',
                ],
            ]);
        } else {
            $builder->add('id_estado', TextType::class, [
                'label' => 'app.solicitudes.form.editable.estado',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'maxlength' => 10,
                ],
            ]);
        }

        $builder->add('observaciones', TextareaType::class, [
            'label' => 'app.solicitudes.form.editable.observaciones',
            'required' => false,
            'attr' => [
                'class' => 'form-control',
                'rows' => 5,
                'maxlength' => 4000,
            ],
        ]);

        $builder->add('motivos_denegacion', TextareaType::class, [
            'label' => 'app.solicitudes.form.editable.motivos_denegacion',
            'required' => false,
            'attr' => [
                'class' => 'form-control',
                'rows' => 4,
                'maxlength' => 500,
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefined(['estados_pref']);
        $resolver->setAllowedTypes('estados_pref', 'array');

        $resolver->setDefaults([
            'estados_pref' => [],
            'csrf_protection' => false,
            'data_class' => null,
            'translation_domain' => 'messages',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return '';
    }
}
