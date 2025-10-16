<?php

namespace App\Form;

use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use App\Entity\Batimentmedazizslouma;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AddEditBatimentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('nbEtage')
            ->add('dateConstruction', \Symfony\Component\Form\Extension\Core\Type\DateType::class, [
    'widget' => 'single_text', // ensures HTML <input type="date">
    'html5' => true,
    'label' => 'Date de construction',
])
            ->add('disponible')
            ->add('submit', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Batimentmedazizslouma::class,
        ]);
    }
}
