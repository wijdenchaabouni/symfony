<?php

namespace App\Form;

use App\Entity\Disponibilite;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DisponibiliteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('jour', TextType::class, [
                'label' => 'Jour : (ex : Lundi)'
            ])
            ->add('heureDebut', DateTimeType::class, [
                'label' => 'Heure début :',
                'widget' => 'single_text'
            ])
            ->add('heureFin', DateTimeType::class, [
                'label' => 'Heure fin :',
                'widget' => 'single_text'
            ])
            ->add('capacite', IntegerType::class, [
                'label' => 'Nombre maximum de rendez-vous :'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Disponibilite::class,
        ]);
    }
}
