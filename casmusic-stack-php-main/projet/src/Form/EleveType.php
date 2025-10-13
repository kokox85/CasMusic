<?php

namespace App\Form;

use App\Entity\Eleve;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class EleveType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class,['label' => 'Nom', 'required' => true])
            ->add('prenom', TextType::class,['label' => 'Prenom', 'required' => true])
            ->add('date_naissance', \Symfony\Component\Form\Extension\Core\Type\DateType::class, [
                'years' => range(1920, date('Y') - 18), // Adulte: au moins 18 ans
                'label' => 'Date de naissance',
                'widget' => 'choice',
                'format' => 'dd/MM/yyyy',
            ])
            // ->add('mineur')
            ->add('adresse_principale')
            ->add('cycle_musical', \Symfony\Component\Form\Extension\Core\Type\ChoiceType::class, [
                'choices'  => [
                    'Cycle I (1)' => 1,
                    'Cycle II (2)' => 2,
                ],
                'label' => 'Cycle musical',
                'expanded' => true, // Affiche comme boutons radio
                'multiple' => false, // Une seule sélection possible
            ])
            ->add('telephone_portable')
            ->add('telephone_domicile')
            ->add('telephone_professionnel')
            ->add('email', EmailType::class,['label' => 'E-Mail', 'required' => true])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Eleve::class,
        ]);
    }
}
