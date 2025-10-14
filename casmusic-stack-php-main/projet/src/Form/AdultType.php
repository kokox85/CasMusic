<?php

namespace App\Form;

use App\Entity\Eleve;
use App\Entity\Inscription;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class AdultType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('annee_scolaire')
            // ->add('date_inscription')
            // ->add('statut')
            ->add('eleve', \App\Form\EleveType::class)
            ->add('numero_contrat_assurance')
            ->add('coefficient_familial', ChoiceType::class, [
                'choices'  => [
                    'Coeff 1' => 'coeff1',
                    'Coeff 2' => 'coeff2',
                    'Coeff 3' => 'coeff3',
                ],
                'label' => 'Coefficient Familial',
                'expanded' => true, // Affiche comme boutons radio
                'multiple' => false, // Une seule sélection possible
            ])
            ->add('discipline_souhaitee', ChoiceType::class, [
                'choices' => [
                    'Chant' => 'chant',
                    'Clarinette' => 'clarinette',
                    'Clavecin' => 'clavecin',
                    'Flûte à bec' => 'flute_bec',
                    'Flûte traversière' => 'flute_traversiere',
                    'Guitare' => 'guitare',
                    'Guitare jazz' => 'guitare_jazz',
                    'Jazz' => 'jazz',
                    'Musiques actuelles' => 'musiques_actuelles',
                    'Percussions' => 'percussions',
                    'Piano' => 'piano',
                    'Saxophone' => 'saxophone',
                    'Trombone' => 'trombone',
                    'Trompette' => 'trompette',
                    'Tuba' => 'tuba',
                    'Violon' => 'violon',
                    'Alto' => 'alto',
                    'Violoncelle' => 'violoncelle',
                    'Contrebasse' => 'contrebasse',
                ],
                'label' => 'Discipline souhaitée',
                'placeholder' => 'Sélectionnez une discipline',
                'required' => true,
            ])
            ->add('type_cours', ChoiceType::class, [
                'choices'  => [
                    'Individuel' => 'individuel',
                ],
                'label' => 'Type de cours',
            ])
            ->add('observations');
            // ->add('date_creation')

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscription::class,
        ]);
    }
}
