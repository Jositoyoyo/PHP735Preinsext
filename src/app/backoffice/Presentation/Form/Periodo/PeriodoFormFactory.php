<?php

namespace Backoffice\Presentation\Form\Periodo;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PeriodoFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('descripcion', TextType::class, [
                'label' => 'backoffice.periodos.form.descripcion',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('anyo_academico', TextType::class, [
                'label' => 'backoffice.periodos.form.anyo_academico',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control', 'placeholder' => '2026-27', 'maxlength' => 7],
                'required' => true,
            ])
            ->add('fecha_desde', DateType::class, [
                'label' => 'backoffice.periodos.form.fecha_desde',
                'translation_domain' => 'messages',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('fecha_hasta', DateType::class, [
                'label' => 'backoffice.periodos.form.fecha_hasta',
                'translation_domain' => 'messages',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['csrf_protection' => false]);
    }

    public function getBlockPrefix(): string
    {
        return 'periodo_form';
    }
}
