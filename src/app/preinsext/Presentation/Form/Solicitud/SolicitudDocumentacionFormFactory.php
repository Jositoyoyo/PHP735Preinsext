<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Preinsext\Domain\Entity\Solicitud;
use Preinsext\Domain\Entity\Documentacion;

class SolicitudDocumentacionFormFactory extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $tipoDocDNI = $options['tipoDocDNI'];
        $tipoDocAut = $options['tipoDocAut'];

        if ($tipoDocDNI instanceof Documentacion) 
        {
            $builder->add('doc_dni', FileType::class, [
                'label' => $tipoDocDNI->getDescripcion(),
                'required' => false,
                'attr' =>
                [
                    'class' => 'form-control form-control-sm file-required mt-1',
                    'size'  => $tipoDocDNI->getCfgFileMaxsize(),
                    'allow' => $tipoDocDNI->getAllowedTypes()
                ],
                'help' => $tipoDocDNI->getDescripcion(),
            ]);
            
            $builder->get('doc_dni')->addModelTransformer(new CallbackTransformer(
                function (?Documentacion $documentacion) {
                    // de modelo a view (File object)
                    return $documentacion ? new File($documentacion->getFullPath()) : null;
                },
                function ($fileObject) {
                    // de view a modelo (string)
                    return $fileObject ? $fileObject->getPathname() : null;
                }
            ));
        }

        if($tipoDocAut instanceof Documentacion)
        {
            $builder->add('doc_autorizacion', FileType::class, [
                'label' => $tipoDocAut->getDescripcion(),
                'required' => false,
                'attr' =>
                [
                    'class' => 'form-control form-control-sm file-required mt-1',
                    'size'  => $tipoDocAut->getCfgFileMaxsize(),
                    'allow' => $tipoDocAut->getAllowedTypes()
                ],
                'help' => $tipoDocAut->getDescripcion(),
            ]);

            $builder->get('doc_autorizacion')->addModelTransformer(new CallbackTransformer(
                function (?Documentacion $documentacion) {
                    // de modelo a view (File object)
                    return $documentacion ? new File($documentacion->getFullPath()) : null;
                },
                function ($fileObject) {
                    // de view a modelo (string)
                    return $fileObject ? $fileObject->getPathname() : null;
                }
            ));

        }

        $builder->add('doc_dni_action', HiddenType::class, [
             'required' => false,
             'mapped'   => false
        ]);

        $builder->add('doc_autorizacion_action', HiddenType::class, [
             'required' => false,
             'mapped'   => false
        ]);

        $builder->add('metodo_pago', ChoiceType::class, [
            'label'    => 'app.form.solicitud.modalidad_pago',
            'choices'  => $options['metodosPago'],
            'expanded' => true, // Radio buttons
            'multiple' => false,
            'required' => true,
        ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Solicitud::class,
            'translation_domain' => 'messages',
            'csrf_protection' => true,
            'method' => 'POST',
            'metodosPago' => [],
            'tipoDocDNI' => [],
            'tipoDocAut' => [],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'form';
    }
}
