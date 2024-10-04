<?php

namespace LandingBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

use LandingBundle\Entity\Landing;

class LandingType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add("titre", TextType::class, array(
                "required" => true,
            ))
            ->add("template", EntityType::class, array(
                "class" => "LandingBundle:Template",
                "choice_label" => "nom"
            ))
            ->add("css", EntityType::class, array(
                "class" => "LandingBundle:Css",
                "choice_label" => "nom"
            ))
            ->add("publie", ChoiceType::class, array(
                'choices' => array(
                    'publié' => true,
                    'non publié' => false
                ),
                "expanded" => true,
                "multiple" => false,
                "data" => 1,
                "choices_as_values" => true
            ))
            ->add("metaKeywords", TextareaType::class, array(
                "required" => false
            ))
            ->add("metaDescription", TextareaType::class, array(
                "required" => false
            ))
            ->add("metaLang", TextType::class, array(
                "required" => false
            ))
            ->add("metaAuthor", TextType::class, array(
                "required" => false
            ));


    }

    public function configureOptions(OptionsResolver $resolver)
    {//liaison

        $resolver->setDefaults(array(
            'data_class' => Landing::class,
            'csrf_protection' => false,
        ));
    }
}


