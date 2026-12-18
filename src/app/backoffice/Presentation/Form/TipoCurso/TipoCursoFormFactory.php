<?php

namespace Backoffice\Presentation\Form\TipoCurso;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TipoCursoFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('codalf', TextType::class, [
                'label' => 'backoffice.tipos_curso.form.codalf',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('nomes', TextType::class, [
                'label' => 'backoffice.tipos_curso.form.nomes',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('nomen', TextType::class, [
                'label' => 'backoffice.tipos_curso.form.nomen',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => false,
            ])
            ->add('tipo_codalf', ChoiceType::class, [
                'label' => 'backoffice.tipos_curso.form.tipo_codalf',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-select'],
                'choices' => array_values(array_map('strval', array_keys($options['tipos']))),
                'choice_label' => static function ($value) use ($options) { return $options['tipos'][$value]; },
                'choice_translation_domain' => false,
                'placeholder' => '',
                'required' => false,
            ])
            ->add('desces', TextareaType::class, [
                'label' => 'backoffice.tipos_curso.form.desces',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control', 'rows' => 4],
                'required' => false,
            ])
            ->add('descen', TextareaType::class, [
                'label' => 'backoffice.tipos_curso.form.descen',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control', 'rows' => 4],
                'required' => false,
            ])
            ->add('activo', CheckboxType::class, [
                'label' => 'backoffice.tipos_curso.form.activo',
                'translation_domain' => 'messages',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['csrf_protection' => false, 'tipos' => []]);
    }

    public function getBlockPrefix(): string
    {
        return 'tipo_curso_form';
    }
}
