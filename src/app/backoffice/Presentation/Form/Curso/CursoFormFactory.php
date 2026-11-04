<?php

namespace Backoffice\Presentation\Form\Curso;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CursoFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $fields = [
            'codalf' => true,
            'nomes' => false,
            'nomen' => false,
            'desces' => false,
            'descen' => false,
            'centro' => false,
            'any_anyaca' => true,
            'tipo_codalf' => false,
            'fecha_inicio' => false,
            'fecha_fin' => false,
            'numhor' => false,
            'anio' => false,
        ];

        foreach ($fields as $field => $required) {
            $type = in_array($field, ['desces', 'descen'], true) ? TextareaType::class : TextType::class;
            $attr = ['class' => 'form-control'];
            if ($type === TextareaType::class) {
                $attr['rows'] = 4;
            }

            $builder->add($field, $type, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'attr' => $attr,
                'required' => $required,
            ]);
        }

        $builder->add('num_semanas', ChoiceType::class, [
            'label' => 'backoffice.cursos.form.num_semanas',
            'translation_domain' => 'messages',
            'attr' => ['class' => 'form-control'],
            'required' => false,
            'placeholder' => '',
            'choices' => $options['semanas'],
        ]);

        $builder->add('mes', ChoiceType::class, [
            'label' => 'backoffice.cursos.form.mes',
            'translation_domain' => 'messages',
            'attr' => ['class' => 'form-control'],
            'required' => false,
            'placeholder' => '',
            'choices' => $options['meses'],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
            'meses' => [],
            'semanas' => [],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'curso_form';
    }
}
