<?php

namespace App\Form;

use App\Entity\Eleve;
use App\Entity\Inscription;
use App\Form\ResponsableLegalType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use function Sodium\add;

class EnfantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('annee_scolaire')
            // ->add('date_inscription')
            // ->add('statut')
             ->add('eleve', \App\Form\EleveMineurType::class)
                ->add('numero_contrat_assurance')
                ->add('coefficient_familial')
//                ->add('discipline_souhaitee')
//                ->add('type_cours', ChoiceType::class, [
//                    'choices'  => [
//                        'Individuel' => 'individuel',
//                        'Collectif' => 'collectif',
//                        'Atelier' => 'atelier',
//                    ],
//                    'label' => 'Type de cours',
//                ])
//                ->add('observations')
                ->add('responsableLegal', ResponsableLegalType::class);
            // ->add('date_creation')

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscription::class,
        ]);
    }
}
