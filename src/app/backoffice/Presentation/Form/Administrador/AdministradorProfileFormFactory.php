<?php

namespace Backoffice\Presentation\Form\Administrador;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AdministradorProfileFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, [
                'label' => 'backoffice.profile.form.nombre',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('password', PasswordType::class, [
                'label' => 'backoffice.profile.form.password',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => false,
            ])
            ->add('confirm_password', PasswordType::class, [
                'label' => 'backoffice.profile.form.confirm_password',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['csrf_protection' => false]);
    }

    public function getBlockPrefix(): string
    {
        return 'admin_profile_form';
    }
}
