<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SolicitudSeleccionarTipoCursoFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('tipoCurso', ChoiceType::class, [
            'choices' => [
                'app.form.solicitud.curso_lengua_cultura' => 'CUCE',
                'app.form.solicitud.curso_fines_especificos' => 'CEFE',
                'app.form.solicitud.curso_dele' => 'DELE',
            ],
            'expanded' => true,   // muestra inputs
            'multiple' => false,  // solo uno
            'label' => false
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}
