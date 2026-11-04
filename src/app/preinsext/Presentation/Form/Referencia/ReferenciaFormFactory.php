<?php

namespace Preinsext\Presentation\Form\Referencia;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class ReferenciaFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder->add('referencia', TextType::class, [
            'label' => 'referencia.label', 
            'required' => true,
            'help' => 'referencia.help',   
            'attr' => [
                'class' => 'form-control rounded-3'
            ]
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'translation_domain' => 'messages', 
           // 'data_class' => ReferenciaRequest::class,
            'csrf_protection' => true,
            'method' => 'POST'
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'form';
    }
}
