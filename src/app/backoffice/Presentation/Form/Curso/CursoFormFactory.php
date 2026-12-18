<?php

namespace Backoffice\Presentation\Form\Curso;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CursoFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        foreach (['codalf', 'nomes', 'nomen', 'desces', 'descen', 'centro', 'anio'] as $field) {
            $type = in_array($field, ['desces', 'descen'], true) ? TextareaType::class : TextType::class;
            $attr = ['class' => 'form-control'];
            if ($type === TextareaType::class) {
                $attr['rows'] = 4;
            }
            $builder->add($field, $type, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'attr' => $attr,
                'required' => $field === 'codalf',
            ]);
        }

        foreach (['any_anyaca' => 'anyos', 'tipo_codalf' => 'tipos'] as $field => $choiceOption) {
            $builder->add($field, ChoiceType::class, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'choice_translation_domain' => false,
                'attr' => ['class' => 'form-select'],
                'required' => $field === 'any_anyaca',
                'placeholder' => '',
                'choices' => $field === 'tipo_codalf' ? array_values(array_map('strval', array_keys($options['tipos']))) : $options[$choiceOption],
                'choice_label' => $field === 'tipo_codalf'
                    ? static function ($value) use ($options) { return $options['tipos'][$value]; }
                    : null,
            ]);
        }

        foreach (['numhor', 'num_semanas', 'mes'] as $field) {
            $builder->add($field, IntegerType::class, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => false,
            ]);
        }

        foreach (['fecha_inicio', 'fecha_fin'] as $field) {
            $builder->add($field, DateType::class, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'widget' => 'single_text',
                'input' => 'string',
                'input_format' => 'd/m/y',
                'attr' => ['class' => 'form-control'],
                'invalid_message' => 'backoffice.cursos.messages.invalid_date',
                'required' => false,
            ]);
            $builder->get($field)->addEventListener(FormEvents::PRE_SUBMIT, static function (FormEvent $event): void {
                $value = $event->getData();
                if ($value === null || $value === '') {
                    return;
                }
                if (!is_string($value) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $parts)
                    || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
                    $event->setData('invalid');
                }
            });
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['csrf_protection' => true, 'anyos' => [], 'tipos' => []]);
    }

    public function getBlockPrefix(): string
    {
        return 'curso_form';
    }
}
