<?php

namespace App\Form;

use App\Entity\Campagne;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;

class CampagneType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre de la campagne',
                'attr' => [
                    'class' => 'modern-input',
                    'placeholder' => 'Ex: Campagne dans le campus',
                ],
            ])
            ->add('ville', TextType::class, [
                'label' => 'Ville',
                'attr' => [
                    'class' => 'modern-input',
                    'placeholder' => 'Ex: Antananarivo',
                ],
            ])
            ->add('date',TextType::class, [
                'label' => 'Date',
                'attr' => [
                'class' => 'form-control form-control-lg mb-3',
                'placeholder' => 'Ex: 2025-10-06',
                'type' => 'date', 
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Campagne::class,
        ]);
    }
}
