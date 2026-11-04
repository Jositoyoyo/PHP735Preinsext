<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Preinsext\Domain\Entity\Solicitud;

class SolicitudDatosPersonalesFormFactory extends AbstractType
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
            'required' => true,
            'attr' => ['class' => 'form-control', 'maxlength' => 100]
        ]);

        $builder->add('apellidos', TextType::class, [
            'label' => 'app.form.solicitud.apellidos',
            'required' => true,
            'attr' => ['class' => 'form-control', 'maxlength' => 200]
        ]);

        $builder->add('sexo', ChoiceType::class, [
            'label' => 'app.form.solicitud.sexo',
            'required' => true,
            'choices' => $options['sexos'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select']
        ]);

        $builder->add('datnacto', DateType::class, [
            'widget' => 'single_text',
            'label' => 'app.form.solicitud.fecha_nacimiento',
            'required' => true,
            'attr' => ['class' => 'form-control', 'type' => 'date']
        ]);

        //nacionalidad
        $builder->add('pai_nacional', ChoiceType::class, [ // ordenar y mayusculas
            'label' => 'app.form.solicitud.nacionalidad',
            'required' => true,
            'choices' => $options['nacionalidades'],
            'choice_value' => function ($value) {
                return $value ? (string) $value : '';
            },
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select']
        ]);

        //ocupacion
        $builder->add('ocupacion', TextType::class, [
            'label' => 'app.form.solicitud.ocupacion',
            'required' => false,
            'attr' => ['class' => 'form-control', 'maxlength' => 250]
        ]);

        //pai_dom
        $builder->add('pai_dom', ChoiceType::class, [ // ordenar y mayusculas
            'label' => 'app.form.solicitud.pais_domicilio',
            'required' => true,
            'choices' => $options['paises'],
            'choice_value' => function ($value) {
                return $value ? (string) $value : '';
            },
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select']
        ]);

        //provincia prvdom
        $builder->add('prvdom', TextType::class, [ // dejar en todos los sitios
            'label' => 'app.form.solicitud.provincia',
            'required' => true,
            'attr' => ['class' => 'form-control', 'maxlength' => 40]
        ]);

        //domicilio, direccion completa
        $builder->add('domdom', TextType::class, [
            'label' => 'app.form.solicitud.domicilio',
            'required' => true,
            'attr' => ['class' => 'form-control', 'maxlength' => 250]
        ]);

        //codigo postal
        $builder->add('cpodom', TextType::class, [
            'label' => 'app.form.solicitud.codigo_postal',
            'required' => true,
            'attr' => ['class' => 'form-control', 'maxlength' => 10]
        ]);

        $builder->add('pre_telefono', TextType::class, [
            'label' => 'app.form.solicitud.prefijo_telefono',
            'required' => false,
            'attr' => ['class' => 'form-control', 'maxlength' => 4]
        ]);

        $builder->add('telefono', TextType::class, [
            'label' => 'app.form.solicitud.telefono',
            'required' => false,
            'attr' => ['class' => 'form-control', 'maxlength' => 10]
        ]);

        $builder->add('pre_movil', TextType::class, [
            'label' => 'app.form.solicitud.prefijo_movil',
            'required' => true,
            'attr' => ['class' => 'form-control' , 'maxlength' => 4]
        ]);

        $builder->add('movil', TextType::class, [
            'label' => 'app.form.solicitud.telefono_movil',
            'required' => true,
            'attr' => ['class' => 'form-control' , 'maxlength' => 10]
        ]);

        $builder->add('email', EmailType::class, [
            'label' => 'app.form.solicitud.email',
            'required' => true,
            'attr' => ['class' => 'form-control', 'maxlength' => 100]
        ]);

        //email_confirmacion
        $builder->add('email_confirmacion', EmailType::class, [
            'label' => 'app.form.solicitud.confirme_email',
            'required' => true,
            'attr' => ['class' => 'form-control' , 'maxlength' => 100]
        ]);

        $builder->add('nivel_espanol', ChoiceType::class, [
            'label' => 'app.form.solicitud.nivel_espanol',
            'required' => true,
            'choices' => $options['nivelesEspanol'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select']
        ]);

        $builder->add('justi_estudio', ChoiceType::class, [
            'label' => 'app.form.solicitud.justi_estudio',
            'required' => true,
            'choices' => $options['justiEstudio'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select']
        ]);

        $builder->add('tiempo_estudio', ChoiceType::class, [
            'label' => 'app.form.solicitud.tiempo_estudio',
            'required' => true,
            'choices' => $options['tiempoEstudio'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select']
        ]);

        $builder->add('como_conoce', ChoiceType::class, [
            'label' => 'app.form.solicitud.como_conoce',
            'required' => true,
            'choices' => $options['comoConoce'],
            'placeholder' => 'app.form.placeholder.seleccione',
            'attr' => ['class' => 'form-select']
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
            'data_class' => Solicitud::class,
            'csrf_protection' => false,
            'method' => 'POST',
            'translation_domain' => 'messages'
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'form';
    }
}
