<?php

namespace App\Form;

use App\Entity\Inscription;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class InscriptionMineurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('eleve', EleveMineurType::class, [
                'label' => false,
            ])
            ->add('responsable', ResponsableLegalType::class, [
                'label' => false,
                'mapped' => false,
            ])
            ->add('lien_parente', ChoiceType::class, [
                'label' => 'Lien de parenté',
                'choices' => [
                    'Père' => 'pere',
                    'Mère' => 'mere',
                    'Tuteur légal' => 'tuteur',
                    'Autre' => 'autre',
                ],
                'placeholder' => '-- Sélectionner --',
                'mapped' => false,
                'required' => true,
            ])
            ->add('coefficient_familial', ChoiceType::class, [
                'choices' => [
                    'Échelon 1' => 'echelon1',
                    'Échelon 2' => 'echelon2',
                    'Échelon 3' => 'echelon3',
                ],
                'label' => 'Coefficient Familial',
                'expanded' => true,
                'multiple' => false,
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
                'required' => false,
            ])
            ->add('type_cours', ChoiceType::class, [
                'choices' => [
                    'Individuel' => 'individuel',
                    'Collectif' => 'collectif',
                ],
                'label' => 'Type de cours',
                'required' => false,
            ])
            ->add('observations', TextType::class, [
                'label' => 'Observations',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscription::class,
        ]);
    }
}
