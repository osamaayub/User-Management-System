<?php

namespace App\Form;

use App\Entity\Person;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'label' => false,
                'required' => false,
                'attr' => array
                (
                    'placeholder' => 'Enter the username'
                ),
                'constraints' => [
                    new NotBlank([
                        'message' => 'username cannot be empty'
                    ])
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => false,
                'attr' => array(
                    'placeholder' => 'Enter the email'
                ),
                'required' => false,
                'constraints' => [
                    new Email([
                        'message' => 'Email must contain @'
                    ]),
                    new NotBlank()
                ]
            ])
            ->add('password', PasswordType::class, [
                'mapped' => false,
                'label' => false,
                'required' => false,
                'attr' => array(
                    'placeholder' => 'Enter the password'
                ),
                'constraints' => [
                    new Length([
                        'min' => 4,
                        'max' => 8,
                        'minMessage' => 'password cannot be less than 4 characters',
                        'maxMessage' => 'password cannot be more than 8 characters'
                    ])

                ]
            ])
            ->add('roles', ChoiceType::class, [
                'attr'=>array(
                    'class'=>''
                ),
                'choices' => [
                    'User'=>'ROLE_USER',
                    'Admin'=>'ROLE_ADMIN'

                ],
                'expanded'=>'true',
                'multiple'=>'true',
                'required'=>true,
                'label'=>false
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Person::class,
        ]);
    }
}
