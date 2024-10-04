<?php

namespace LandingBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\File as FileConstraint;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use LandingBundle\Entity\Template;

class TemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add("nom", TextType::class, array(
                "constraints" => array(),
                "required" => true,
            ))
            ->add("fichier", FileType::class, array(
                "mapped" => false,
                "required" => false,
                "constraints" => array(
                    new FileConstraint(array(
                        "maxSize" => "3M",
                        "maxSizeMessage" => "Fichier trop lourd",
                        "mimeTypesMessage" => "Format de fichier invalide",
                        /* "mimeTypes"=>array(

                         ),*/
                    )),
                ),
            ));
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => Template::class,
            'csrf_protection' => false,
        ));
    }

}