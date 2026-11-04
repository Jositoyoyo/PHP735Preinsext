<?php

namespace Preinsext\Presentation\Form\Acceso;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Base\Shared\Presentation\Form\BooleanToSNTransformer;
use Preinsext\Application\UseCase\Acceso\AccesoCommand;

class AccesoFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder->add('tipoDocumento', ChoiceType::class, [
            'label' => 'acceso.tipo_documento.label',
            'required' => true,
            'choices' => $options['tiposDocumentos'],
            'data' => $options['actualTipoDocumento'],
            'placeholder' => 'acceso.tipo_documento.placeholder',
            'attr' => ['class' => 'form-select']
        ]);

        $builder->add('numDocumento', TextType::class, [
            'label' => 'acceso.num_documento.label',
            'required' => true,
            'help' => 'acceso.num_documento.help',
            'attr' => ['class' => 'form-control rounded-3', 'maxlength' => 20]
        ]);

        $builder->add('aceptoPolitica', CheckboxType::class, [
            'label' => 'app.form.acceso.privacidad',
            'mapped' => false,
            'required' => true,
        ])->get('aceptoPolitica')->addModelTransformer(new BooleanToSNTransformer());
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        // Registramos las opciones personalizadas
        $resolver->setDefined(['tiposDocumentos', 'actualTipoDocumento']);

        // Opcional: definir tipos permitidos
        $resolver->setAllowedTypes('tiposDocumentos', 'array');
        $resolver->setAllowedTypes('actualTipoDocumento', ['null', 'string']);

        $resolver->setDefaults([
            'tiposDocumentos' => [],
            'translation_domain' => 'messages', 
            'actualTipoDocumento' => null,
            'data_class' => AccesoCommand::class,
            'csrf_protection' => true,
            'method' => 'POST'
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'form';
    }
}
