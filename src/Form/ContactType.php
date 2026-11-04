<?php

namespace App\Form;

use App\Entity\ContactMessage;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Votre Nom',
                'attr' => [
                    'class' => 'form-control rounded-3 py-3',
                    'placeholder' => 'Veuillez entrer votre nom complet'
                ],
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer votre nom.')
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => 'Votre Adresse Email',
                'attr' => [
                    'class' => 'form-control rounded-3 py-3',
                    'placeholder' => 'Veuillez entrer votre adresse email'
                ],
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer votre email.'),
                    new Email(message: 'L\'email "{{ value }}" n\'est pas valide.')
                ]
            ])
            ->add('subject', TextType::class, [
                'label' => 'Sujet',
                'attr' => [
                    'class' => 'form-control rounded-3 py-3',
                    'placeholder' => 'Objet de votre message'
                ],
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer un sujet.')
                ]
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Votre Message',
                'attr' => [
                    'class' => 'form-control rounded-3 py-3',
                    'rows' => 6,
                    'placeholder' => 'Parlez-moi de votre projet...'
                ],
                'constraints' => [
                    new NotBlank(message: 'Veuillez écrire un message.')
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContactMessage::class,
        ]);
    }
}