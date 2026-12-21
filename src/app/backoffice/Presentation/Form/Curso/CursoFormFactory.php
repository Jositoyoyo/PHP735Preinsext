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
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;

class CursoFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        foreach (['codalf', 'nomes', 'nomen', 'desces', 'descen'] as $field) {
            $type = in_array($field, ['desces', 'descen'], true) ? TextareaType::class : TextType::class;
            $attr = ['class' => 'form-control'];
            if ($type === TextareaType::class) {
                $attr['rows'] = 4;
            }
            $builder->add($field, $type, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'attr' => $attr,
                'required' => $type !== TextareaType::class,
                'constraints' => $type === TextareaType::class ? [] : [new NotBlank(['message' => 'backoffice.cursos.messages.required'])],
            ]);
        }

        foreach (['any_anyaca' => 'anyos', 'tipo_codnum' => 'tipos', 'centro' => 'centros'] as $field => $choiceOption) {
            $builder->add($field, ChoiceType::class, [
                'label' => $field === 'tipo_codnum' ? 'backoffice.cursos.form.tipo_codalf' : 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'choice_translation_domain' => false,
                'attr' => ['class' => 'form-select'],
                'disabled' => $field === 'any_anyaca',
                'required' => true,
                'constraints' => [new NotBlank(['message' => 'backoffice.cursos.messages.required'])],
                'placeholder' => '',
                'choices' => $field !== 'any_anyaca' ? array_values(array_map('strval', array_keys($options[$choiceOption]))) : $options[$choiceOption],
                'choice_label' => $field !== 'any_anyaca'
                    ? static function ($value) use ($options, $choiceOption) { return $options[$choiceOption][$value]; }
                    : null,
            ]);
        }

        foreach (['num_semanas' => 'semanas', 'mes' => 'meses'] as $field => $choiceOption) {
            $builder->add($field, ChoiceType::class, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'choice_translation_domain' => false,
                'attr' => ['class' => 'form-select'],
                'required' => true,
                'constraints' => [new NotBlank(['message' => 'backoffice.cursos.messages.required'])],
                'placeholder' => '',
                'choices' => array_values(array_map('strval', array_keys($options[$choiceOption]))),
                'choice_label' => static function ($value) use ($options, $choiceOption) { return $options[$choiceOption][$value]; },
                'choice_attr' => static function ($value) use ($field, $options) {
                    return $field === 'num_semanas' && !in_array($value, $options['semanas_activas'], true)
                        ? ['data-historical' => 'true'] : [];
                },
            ]);
        }

        foreach (['numhor', 'anio'] as $field) {
            $builder->add($field, IntegerType::class, [
                'label' => 'backoffice.cursos.form.' . $field,
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control', 'min' => $field === 'numhor' ? 0 : 1, 'step' => 1],
                'required' => true,
                'invalid_message' => 'backoffice.cursos.messages.invalid_' . $field,
                'constraints' => [
                    new NotBlank(['message' => 'backoffice.cursos.messages.required']),
                    new GreaterThanOrEqual(['value' => $field === 'numhor' ? 0 : 1, 'message' => 'backoffice.cursos.messages.invalid_' . $field]),
                ],
            ]);
            $builder->get($field)->addEventListener(FormEvents::PRE_SUBMIT, static function (FormEvent $event): void {
                $value = $event->getData();
                if ($value !== null && $value !== '' && (!is_string($value) || !preg_match('/^[0-9]+$/D', $value))) {
                    $event->setData('invalid');
                }
            });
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
                'required' => true,
                'constraints' => [new NotBlank(['message' => 'backoffice.cursos.messages.required'])],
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
        $resolver->setDefaults(['csrf_protection' => true, 'anyos' => [], 'tipos' => [], 'centros' => [], 'meses' => [], 'semanas' => [], 'semanas_activas' => []]);
    }

    public function getBlockPrefix(): string
    {
        return 'curso_form';
    }
}
