<?php

namespace App\Form;

use App\Entity\ResponsableLegal;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TelType;

class ResponsableLegalType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du responsable',
                'required' => true,
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom du responsable',
                'required' => true,
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mail du responsable',
                'required' => true,
            ])
            ->add('telephone_portable', TelType::class, [
                'label' => 'Téléphone du responsable',
                'required' => true,
                'error_bubbling' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ResponsableLegal::class,
        ]);
    }
}
