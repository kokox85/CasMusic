<?php

namespace App\Form;

use App\Entity\Eleve;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class EleveMineurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['label' => 'Nom', 'required' => true])
            ->add('prenom', TextType::class, ['label' => 'Prénom', 'required' => true])
            ->add('date_naissance', \Symfony\Component\Form\Extension\Core\Type\DateType::class, [
                'years' => range(date('Y') - 18, date('Y') - 3), // Mineur: moins de 18 ans
                'label' => 'Date de naissance',
                'widget' => 'choice',
                'format' => 'dd/MM/yyyy',
            ])
            ->add('adresse_principale', TextType::class, [
                'label' => 'Adresse principale',
                'required' => true,
            ])
            ->add('cycle_musical', ChoiceType::class, [
                'choices' => [
                    '1er cycle' => '1',
                    '2ème cycle' => '2',                ],
                'label' => 'Cycle musical',
                'expanded' => true,
                'multiple' => false,
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-Mail de l\'élève',
                'required' => false,
            ])
            ->add('telephone_portable', TelType::class, [
                'label' => 'Téléphone portable',
                'required' => false,
                'error_bubbling' => false,
            ])
            ->add('telephone_domicile', TelType::class, [
                'label' => 'Téléphone domicile',
                'required' => false,
                'error_bubbling' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Eleve::class,
        ]);
    }
}
