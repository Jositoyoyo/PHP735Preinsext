<?php

namespace Backoffice\Presentation\Form\Panel;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class PanelFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('periodo_codnum', ChoiceType::class, [
            'label' => 'app.panel.period_selector.label',
            'required' => true,
            'choices' => $options['periodos'],
            'placeholder' => 'app.panel.select_period',
            'disabled' => count($options['periodos']) === 0,
            'attr' => ['class' => 'form-select'],
            'constraints' => [
                new Assert\NotBlank(['message' => 'app.panel.period_selector.required']),
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefined('periodos');
        $resolver->setAllowedTypes('periodos', 'array');
        $resolver->setDefaults([
            'periodos' => [],
            'csrf_protection' => false,
            'method' => 'POST',
            'translation_domain' => 'messages',
            'data_class' => null,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'panel_form';
    }
}
