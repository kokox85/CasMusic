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
            ->add('coefficient_familial')
            ->add('discipline_souhaitee')
            ->add('type_cours', ChoiceType::class, [
                'choices'  => [
                    'Individuel' => 'individuel',
                    'Collectif' => 'collectif',
                    'Atelier' => 'atelier',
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
