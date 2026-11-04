<?php

namespace Backoffice\Presentation\Form\Security;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PasswordChangeFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('password', PasswordType::class, [
                'label' => 'backoffice.password_change.form.password',
                'translation_domain' => 'messages',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '********',
                ],
                'required' => true,
            ])
            ->add('confirm_password', PasswordType::class, [
                'label' => 'backoffice.password_change.form.confirm_password',
                'translation_domain' => 'messages',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '********',
                ],
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => false,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'password_change_form';
    }
}
