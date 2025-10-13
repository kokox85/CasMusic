<?php

namespace App\Form;

use App\Entity\Eleve;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Types de formulaire
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

// Validators
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\Date;

class EleveMineurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Le nom est obligatoire.']),
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le nom ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Le prénom est obligatoire.']),
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le prénom ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('date_naissance', \Symfony\Component\Form\Extension\Core\Type\DateType::class, [
                'years' => range(date('Y') - 17, date('Y')-4), // Enfant: moins de 18 ans
                'label' => 'Date de naissance',
                'widget' => 'choice',
                'format' => 'dd/MM/yyyy',
                'constraints' => [
                    new NotBlank(['message' => 'La date de naissance est obligatoire.']),
                    new Date(['message' => 'Date invalide.']),
                ],
            ])
            ->add('adresse_principale', TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'L\'adresse principale est obligatoire.']),
                    new Length(['max' => 255]),
                ],
            ])
            ->add('cycle_musical', ChoiceType::class, [
                'choices'  => [
                    'Cycle I ' => 1,
                    'Cycle II ' => 2,
                ],
                'label' => 'Cycle musical',
                'expanded' => true,
                'multiple' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez choisir un cycle musical.']),
                ],
            ])
            ->add('telephone_portable', TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le numéro de portable est obligatoire.']),
                    new Regex([
                        'pattern' => '/^\+?[0-9]{10,15}$/',
                        'message' => 'Numéro de portable invalide. Exemple : +33612345678'
                    ]),
                ],
            ])
            ->add('telephone_domicile', TextType::class, [
                'required' => false,
                'constraints' => [
                    new Regex([
                        'pattern' => '/^\+?[0-9]{10,15}$/',
                        'message' => 'Numéro de téléphone domicile invalide. Exemple : +33123456789'
                    ]),
                ],
            ])
            ->add('telephone_professionnel', TextType::class, [
                'required' => false,
                'constraints' => [
                    new Regex([
                        'pattern' => '/^\+?[0-9]{10,15}$/',
                        'message' => 'Numéro professionnel invalide. Exemple : +33123456789'
                    ]),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-Mail',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'L\'email est obligatoire.']),
                    new Email(['message' => 'Email invalide.']),
                    new Length(['max' => 255]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => \App\Entity\Eleve::class, // 👈 Très important
        ]);
    }
}
