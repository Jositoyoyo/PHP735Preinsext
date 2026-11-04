<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Base\Shared\Presentation\Form\BooleanToSNTransformer;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudAlojamientoFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder->add('aloj_check', RadioType::class, [
            'required' => false,
            'value' => 'S',
            'label' => 'app.form.solicitud.residencias'
        ])->get('aloj_check')->addModelTransformer(new BooleanToSNTransformer());

        $builder->add('aloj_tipo', ChoiceType::class, [
            'choices' => $options['tiposAlojamientos'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'required' => false,
            'label' => 'app.form.solicitud.tipo_habitacion',
        ]);

        $builder->add('aloj_fini', DateType::class, [
            'widget' => 'single_text',
            'required' => false,
            'label' => 'app.form.solicitud.fecha_inicio',
        ]);

        $builder->add('aloj_ffin', DateType::class, [
            'widget' => 'single_text',
            'required' => false,
            'label' => 'app.form.solicitud.fecha_fin',
        ]);

        /*
        $builder->add('aloj_familia', CheckboxType::class, [
            'required' => false,
            'label' => 'app.form.solicitud.alojamiento_familias',
        ])->get('aloj_familia')->addModelTransformer(new BooleanToSNTransformer());
        */

        $builder->add('aloj_no_check', RadioType::class, [
            'required' => false,
            'value' => 'S',
            'label' => 'app.form.solicitud.no_alojamiento'
        ])->get('aloj_no_check')->addModelTransformer(new BooleanToSNTransformer());
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Solicitud::class,
            'translation_domain' => 'messages',
            'csrf_protection' => false,
            'method' => 'POST',
            'tiposAlojamientos' => []
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'form';
    }
}
