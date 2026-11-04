<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Base\Shared\Presentation\Form\BooleanToSNTransformer;
use Preinsext\Domain\Entity\Solicitud;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SolicitudResumenFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('acepto_condiciones', CheckboxType::class, [
            'label' => 'app.form.solicitud.acepto_condiciones',
            'mapped' => true,
            'required' => true,
        ])->get('acepto_condiciones')->addModelTransformer(new BooleanToSNTransformer());

        $builder->add('consiento_imagen', CheckboxType::class, [
            'label' => 'app.form.solicitud.consiento_imagen',
            'mapped' => true,
            'required' => false,
        ])->get('consiento_imagen')->addModelTransformer(new BooleanToSNTransformer());
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Solicitud::class,
            'csrf_protection' => false,
            'method' => 'POST',
            'translation_domain' => 'messages',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'form';
    }
}
