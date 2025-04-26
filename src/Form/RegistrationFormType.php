<?php

namespace App\Form;

use App\Entity\Person;
use App\Entity\Profile;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email',EmailType::class,[
                'required'=>false,
                'attr'=>array(
                'placeholder'=>'Enter the Email')
                ,'constraints'=>[
                    new NotBlank([
                        'message'=>'Email Not Empty!'
                    ])
                ]
            ])
            ->add('username',TextType::class,[
                'required'=>false,
                'attr'=>array(
                    'placeholder'=>'Enter the username'
                ),
                'constraints'=>[
                    new NotBlank([
                       'message'=>'username cannot be empty!'
                    ])
                ]
            ])
            ->add('password',PasswordType::class,[
                'required'=>false,
                'attr'=>array(
                    'placeholder'=>'Enter the password'
                ),
                'constraints'=>[
                    new Length([
                        'min'=>4,
                        'max'=>8,
                        'minMessage'=>'password cannot be more than 4 characters',
                        'maxMessage'=>'password cant be more than 8 characters'
                    ])
                ]
            ])
            ->add('roles',ChoiceType::class,[
                'choices'=>[
                    'User'=>'ROLE_USER',
                    'Admin'=>'ROLE_ADMIN'
                ],
                'expanded'=>true,
                'multiple'=>true,
                'label'=>'Roles'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Person::class,
        ]);
    }
}
