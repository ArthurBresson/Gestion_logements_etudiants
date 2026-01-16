<?php

namespace App\Form;

use App\Entity\Commodite;
use App\Entity\Espace;
use App\Entity\Tarif;
use App\Entity\TypeEspace;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EspaceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('cpEsp')
            ->add('adresseEsp')
            ->add('villeEsp')
            ->add('titreEsp')
            ->add('datePubliEsp')
            ->add('surface')
            ->add('descEsp')
            ->add('nbMaxColocEsp')
            ->add('availableFromEsp')
            ->add('availableToEsp')
            ->add('typeEspace', EntityType::class, [
                'class' => TypeEspace::class,
                'choice_label' => 'id',
            ])
            ->add('commodites', EntityType::class, [
                'class' => Commodite::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('tarif', EntityType::class, [
                'class' => Tarif::class,
                'choice_label' => 'id',
            ])
            ->add('utilisateurs', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('owner', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Espace::class,
        ]);
    }
}
