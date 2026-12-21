<?php

namespace Backoffice\Presentation\Form\Curso;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CursoListFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        foreach (['codigo' => 'codalf', 'nombre' => 'resumen'] as $field => $label) {
            $builder->add($field, TextType::class, [
                'label' => 'backoffice.cursos.table.' . $label,
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ]);
        }
        foreach (['tipo_curso' => ['tipos', 'backoffice.cursos.form.tipo_codalf'], 'semanas' => ['semanas', 'backoffice.cursos.table.num_semanas'], 'mes' => ['meses', 'backoffice.cursos.table.mes']] as $field => $config) {
            list($option, $label) = $config;
            $builder->add($field, ChoiceType::class, [
                'label' => $label,
                'required' => false,
                'placeholder' => 'backoffice.cursos.filters.all',
                'choice_translation_domain' => false,
                'choices' => array_values(array_map('strval', array_keys($options[$option]))),
                'choice_label' => static function ($value) use ($options, $option) { return $options[$option][$value]; },
                'attr' => ['class' => 'form-select'],
            ]);
        }
        foreach (['fecha_inicio', 'fecha_fin'] as $field) {
            $builder->add($field, DateType::class, [
                'label' => 'backoffice.cursos.form.' . $field,
                'required' => false,
                'widget' => 'single_text',
                'input' => 'string',
                'input_format' => 'Y-m-d',
                'attr' => ['class' => 'form-control'],
            ]);
        }
        $builder->add('estado', ChoiceType::class, [
            'label' => 'backoffice.cursos.table.activo',
            'required' => false,
            'placeholder' => 'backoffice.cursos.filters.all',
            'choices' => ['backoffice.cursos.status.active' => 'S', 'backoffice.cursos.status.inactive' => 'N'],
            'attr' => ['class' => 'form-select'],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null, 'method' => 'GET', 'csrf_protection' => false,
            'translation_domain' => 'messages', 'tipos' => [], 'semanas' => [], 'meses' => [],
        ]);
        $resolver->setAllowedTypes('tipos', 'array');
        $resolver->setAllowedTypes('semanas', 'array');
        $resolver->setAllowedTypes('meses', 'array');
    }

    public function getBlockPrefix(): string { return ''; }
}
