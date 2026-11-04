<?php

namespace Backoffice\Presentation\Form\Administrador;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AdministradorFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, [
                'label' => 'backoffice.users.form.nombre',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('email', EmailType::class, [
                'label' => 'backoffice.users.form.email',
                'translation_domain' => 'messages',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('is_superuser', CheckboxType::class, [
                'label' => 'backoffice.users.form.is_superuser',
                'translation_domain' => 'messages',
                'required' => false,
            ])
            ->add('is_active', CheckboxType::class, [
                'label' => 'backoffice.users.form.is_active',
                'translation_domain' => 'messages',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['csrf_protection' => false]);
    }

    public function getBlockPrefix(): string
    {
        return 'admin_user_form';
    }
}
