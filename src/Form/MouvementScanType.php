<?php

namespace App\Form;

use App\Entity\Mouvement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MouvementScanType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('operation', ChoiceType::class, [
                'label' => 'Opération',
                'choices' => [
                    'Sortie — emprunter l’outil' => Mouvement::TYPE_SORTIE,
                    'Entrée — retour de l’outil' => Mouvement::TYPE_ENTREE,
                ],
                'expanded' => true,
                'data' => Mouvement::TYPE_SORTIE,
            ])
            ->add('codeBarre', TextType::class, [
                'label' => 'Code-barres Code 128',
                'mapped' => false,
                'constraints' => [
                    new NotBlank(message: 'Scannez ou saisissez un code-barres.'),
                ],
                'attr' => [
                    'autofocus' => true,
                    'autocomplete' => 'off',
                    'placeholder' => 'Scanner le code-barres de l’outil',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
        ]);
    }
}
