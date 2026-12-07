<?php

namespace App\Form;

use App\Entity\Chantier;
use App\Entity\Mouvement;
use App\Entity\Outil;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MouvementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('commentaireSortie')
            ->add('commentaireRetour')
            ->add('statutMouvement')
            ->add('dateEmprunt')
            ->add('dateRetourEffective')
            ->add('outil', EntityType::class, [
                'class' => Outil::class,
                'choice_label' => 'marque',
            ])
            ->add('utilisateur', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => 'nom',
            ])
            ->add('chantier', EntityType::class, [
                'class' => Chantier::class,
                'choice_label' => 'client',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Mouvement::class,
        ]);
    }
}
