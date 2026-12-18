<?php

namespace Backoffice\Presentation\Form\Tasa;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Backoffice\Application\UseCase\Tasa\Create\CreateTasaCommand;
use Backoffice\Application\UseCase\Tasa\Update\UpdateTasaCommand;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class TasaFormFactory extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['data_class'] !== CreateTasaCommand::class) {
        $builder->add('cursoCodigo', ChoiceType::class, [
            'label' => 'backoffice.tasas.form.curso_codigo',
            'required' => true,
            'disabled' => $options['identity_locked'],
            'constraints' => [new NotBlank(['message' => 'backoffice.tasas.messages.curso_codigo_invalid'])],
            'attr' => ['class' => 'form-select'],
            'placeholder' => '', 'choices' => $options['course_codes'], 'choice_translation_domain' => false,
        ]);
        }

        $builder->add('anyoAcademico', ChoiceType::class, [
            'label' => 'backoffice.tasas.form.anyo_academico',
            'required' => true,
            'disabled' => true,
            'attr' => ['class' => 'form-select'],
            'placeholder' => '', 'choices' => $options['academic_years'], 'choice_translation_domain' => false,
        ]);

        $builder->add('conceptoPresupuesto', ChoiceType::class, [
            'label' => 'backoffice.tasas.form.concepto_presupuesto',
            'required' => true,
            'constraints' => [new NotBlank(['message' => 'backoffice.tasas.messages.import_concept_required'])],
            'attr' => ['class' => 'form-select'],
            'placeholder' => 'backoffice.tasas.form.sin_clasificar',
            'choices' => [
                'backoffice.tasas.conceptos.matricula'   => 'MATRICULA',
                'backoffice.tasas.conceptos.alojamiento' => 'ALOJAMIENTO',
                'backoffice.tasas.conceptos.dia_extra'   => 'DIA_EXTRA',
                'backoffice.tasas.conceptos.otro'        => 'OTRO',
            ],
        ]);

        $builder->add('descripcion', TextType::class, [
            'label' => 'backoffice.tasas.form.descripcion',
            'required' => true,
            'constraints' => [new NotBlank(['message' => 'backoffice.tasas.messages.descripcion_invalid'])],
            'attr' => ['class' => 'form-control', 'maxlength' => 75]
        ]);

        $builder->add('descripcionIngles', TextType::class, [
            'label' => 'backoffice.tasas.form.descripcion_ingles',
            'required' => true,
            'constraints' => [new NotBlank(['message' => 'backoffice.tasas.messages.descripcion_ingles_invalid'])],
            'attr' => ['class' => 'form-control', 'maxlength' => 75]
        ]);

        $builder->add('importe', TextType::class, [
            'label' => 'backoffice.tasas.form.importe',
            'required' => true,
            'constraints' => [new NotBlank(['message' => 'backoffice.tasas.messages.importe_invalid']), new Regex(['pattern' => '/^\d{1,10}(?:[.,]\d{1,2})?$/D', 'message' => 'backoffice.tasas.messages.importe_invalid'])],
            'attr' => [
                'class' => 'form-control',
                'inputmode' => 'decimal',
                'pattern' => '[0-9]{1,10}([.,][0-9]{1,2})?'
            ]
        ]);


    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
            'csrf_protection' => true,
            'method' => 'POST',
            'course_codes' => [],
            'academic_years' => [],
            'identity_locked' => false,
            'translation_domain' => 'messages'
        ]);
        $resolver->setAllowedValues('data_class', [
            CreateTasaCommand::class,
            UpdateTasaCommand::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'form';
    }
}
