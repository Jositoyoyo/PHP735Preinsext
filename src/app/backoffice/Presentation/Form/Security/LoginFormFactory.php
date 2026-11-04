<?php

namespace Backoffice\Presentation\Form\Security;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LoginFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'form.email',
                'translation_domain' => 'messages',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'admin@example.com',
                ],
                'required' => true,
            ])
            ->add('password', PasswordType::class, [
                'label' => 'form.password',
                'translation_domain' => 'messages',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '••••••••',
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
        return 'login_form';
    }
}
