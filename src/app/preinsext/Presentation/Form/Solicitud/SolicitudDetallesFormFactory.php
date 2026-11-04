<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Base\Shared\Presentation\Form\BooleanToSNTransformer;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudDetallesFormFactory extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder->add('tipodoc', ChoiceType::class, [
            'label' => 'app.form.solicitud.tipo_documento',
            'required' => false,
            'choices' => $options['tiposDocumentos'],
            'choice_value' => function ($value) {
                return $value ? (string) $value : '';
            },         
            'placeholder' => 'acceso.tipo_documento.placeholder',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        $builder->add('numdoc', TextType::class, [
            'label' => 'app.form.solicitud.numero_documento',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('nombre', TextType::class, [
            'label' => 'app.form.solicitud.nombre',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('apellidos', TextType::class, [
            'label' => 'app.form.solicitud.apellidos',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('sexo', ChoiceType::class, [
            'label' => 'app.form.solicitud.sexo',
            'required' => false,
            'choices' => $options['sexos'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        $builder->add('datnacto', DateType::class, [
            'widget' => 'single_text',
            'label' => 'app.form.solicitud.fecha_nacimiento',
            'required' => false,
            'attr' => ['class' => 'form-control', 'type' => 'date', 'readonly' => true]
        ]);

        //nacionalidad
        $builder->add('pai_nacional', ChoiceType::class, [
            'label' => 'app.form.solicitud.nacionalidad',
            'required' => false,
            'choices' => $options['nacionalidades'],
            'choice_value' => function ($value) {
                return $value ? (string) $value : '';
            },
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        //ocupacion
        $builder->add('ocupacion', TextType::class, [
            'label' => 'app.form.solicitud.ocupacion',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        //pai_dom
        $builder->add('pai_dom', ChoiceType::class, [
            'label' => 'app.form.solicitud.pais_domicilio',
            'required' => false,
            'choices' => $options['paises'],
            'choice_value' => function ($value) {
                return $value ? (string) $value : '';
            },
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        //provincia prvdom
        $builder->add('prvdom', TextType::class, [
            'label' => 'app.form.solicitud.provincia',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        //domicilio, direccion completa
        $builder->add('domdom', TextType::class, [
            'label' => 'app.form.solicitud.domicilio',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        //codigo postal
        $builder->add('cpodom', TextType::class, [
            'label' => 'app.form.solicitud.codigo_postal',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('pre_telefono', TextType::class, [
            'label' => 'app.form.solicitud.prefijo_telefono',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('telefono', TextType::class, [
            'label' => 'app.form.solicitud.telefono',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('pre_movil', TextType::class, [
            'label' => 'app.form.solicitud.prefijo_movil',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('movil', TextType::class, [
            'label' => 'app.form.solicitud.telefono_movil',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('email', EmailType::class, [
            'label' => 'app.form.solicitud.email',
            'required' => false,
            'attr' => ['class' => 'form-control', 'readonly' => true]
        ]);

        $builder->add('nivel_espanol', ChoiceType::class, [
            'label' => 'app.form.solicitud.nivel_espanol',
            'required' => false,
            'choices' => $options['nivelesEspanol'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        $builder->add('justi_estudio', ChoiceType::class, [
            'label' => 'app.form.solicitud.justi_estudio',
            'required' => false,
            'choices' => $options['justiEstudio'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        $builder->add('tiempo_estudio', ChoiceType::class, [
            'label' => 'app.form.solicitud.tiempo_estudio',
            'required' => false,
            'choices' => $options['tiempoEstudio'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        $builder->add('como_conoce', ChoiceType::class, [
            'label' => 'app.form.solicitud.como_conoce',
            'required' => false,
            'choices' => $options['comoConoce'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select', 'disabled' => true]
        ]);

        //alojamiento
        $builder->add('aloj_check', RadioType::class, [
            'required' => false,
            'value' => 'S',
            'label' => 'app.form.solicitud.residencias',
        ])->get('aloj_check')->addModelTransformer(new BooleanToSNTransformer());

        $builder->add('aloj_tipo', ChoiceType::class, [
            'choices' => $options['tiposAlojamientos'],
            'required' => false,
            'label' => 'app.form.solicitud.tipo_habitacion',
            'disabled' => true
        ]);

        $builder->add('aloj_fini', DateType::class, [
            'widget' => 'single_text',
            'required' => false,
            'label' => 'app.form.solicitud.fecha_inicio',
            'disabled' => true
        ]);

        $builder->add('aloj_ffin', DateType::class, [
            'widget' => 'single_text',
            'required' => false,
            'label' => 'app.form.solicitud.fecha_fin',
            'disabled' => true
        ]);

        $builder->add('aloj_no_check', RadioType::class, [
            'required' => false,
            'value' => 'S',
            'label' => 'app.form.solicitud.no_alojamiento',
        ])->get('aloj_no_check')->addModelTransformer(new BooleanToSNTransformer());

        $builder->add('metodo_pago', ChoiceType::class, [
            'label' => 'app.form.solicitud.modalidad_pago',
            'required' => false,
            'choices' => $options['metodosPago']
        ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'tiposDocumentos'=> [],
            'nivelesEspanol' => [],
            'justiEstudio'   => [],
            'tiempoEstudio'  => [],
            'comoConoce'     => [],
            'paises'         => [],
            'nacionalidades' => [],
            'sexos'          => [],
            'tiposAlojamientos' => [],
            'metodosPago' => [],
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
