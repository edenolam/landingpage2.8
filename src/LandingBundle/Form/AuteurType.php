<?php

namespace LandingBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use LandingBundle\Entity\Auteur;

class AuteurType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options)
    {

        $builder
            ->add("nom", TextType::class, array(
                "constraints" => array(),
                "required" => true,
            ))
            ->add("username", TextType::class, array(
                "constraints" => array(),
                "required" => true,
            ))
            ->add("email", TextType::class, array(
                "constraints" => array(),
                "required" => true,
            ))
            ->add('superAdmin', ChoiceType::class, array(
                'choices' => array(
                    'superAdmin' => true,
                    'auteur' => false,
                ),
                "expanded" => true,
                "multiple" => false,
                "choices_as_values" => true,
            ))
            ->add('password', RepeatedType::class, array(
                'type' => PasswordType::class,
                'invalid_message' => 'les mots de passe doivent correspondre.',
                'options' => array('attr' => array('class' => 'password-field')),
                //'required' => true,
                'first_options' => array('label' => 'mot de passe'),
                'second_options' => array('label' => 'repetez le mot de passe'),
            ));

    }

    public function configureOptions(OptionsResolver $resolver)
    {

        $resolver->setDefaults(array(
            'data_class' => Auteur::class,
            'csrf_protection' => false,
        ));
    }

}
