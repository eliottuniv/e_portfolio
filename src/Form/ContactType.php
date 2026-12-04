<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom / Entreprise',
                'attr' => ['placeholder' => 'Ex. Camille Dupont — TechCorp'],
                'constraints' => [
                    new Assert\NotBlank(message: 'Merci d’indiquer ton nom ou ton entreprise.'),
                    new Assert\Length(min: 2, minMessage: 'Ce champ doit contenir au moins {{ limit }} caractères.'),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse e-mail',
                'attr' => ['placeholder' => 'nom@entreprise.fr'],
                'constraints' => [
                    new Assert\NotBlank(message: 'Merci d’indiquer une adresse e-mail.'),
                    new Assert\Email(message: 'Cette adresse e-mail n’est pas valide.'),
                ],
            ])
            ->add('subject', TextType::class, [
                'label' => 'Objet',
                'attr' => ['placeholder' => 'Proposition d’alternance, échange technique…'],
                'constraints' => [
                    new Assert\NotBlank(message: 'Merci de préciser l’objet du message.'),
                ],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'attr' => [
                    'rows' => 5,
                    'placeholder' => 'Bonjour Eliott, nous aimerions échanger avec toi concernant…',
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Le message ne peut pas être vide.'),
                    new Assert\Length(min: 10, minMessage: 'Ton message doit contenir au moins {{ limit }} caractères.'),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}