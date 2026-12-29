<?php

namespace App\Form;

use App\Entity\Emprunt;
use App\Entity\Emprunteur;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmpruntType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $date = ['widget' => 'single_text', 'input' => 'datetime_immutable'];

        $builder
            ->add('materiel', EntityType::class, [
                'class' => Materiel::class,
                'choice_label' => fn (Materiel $m) => $m->getReference().' - '.$m->getNom(),
                'placeholder' => 'Choisir',
            ])
            ->add('emprunteur', EntityType::class, [
                'class' => Emprunteur::class,
                'choice_label' => fn (Emprunteur $e) => $e->getPrenom().' '.$e->getNom(),
                'placeholder' => 'Choisir',
            ])
            ->add('dateEmprunt', DateType::class, $date)
            ->add('dateRetourPrevue', DateType::class, $date);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Emprunt::class]);
    }
}