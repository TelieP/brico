<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', null, ['label' => 'Adresse e-mail'])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'required' => $options['password_required'],
                'label' => $options['password_required'] ? 'Mot de passe' : 'Nouveau mot de passe (facultatif)',
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => $options['password_required']
                    ? [new NotBlank(), new Length(min: 12, minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.')]
                    : [],
            ])
            ->add('nom', null, ['label' => 'Nom'])
            ->add('prenom', null, ['label' => 'Prénom'])
            ->add('telephone', null, ['label' => 'Téléphone'])
            ->add('fonction', null, ['label' => 'Fonction'])
            ->add('roles', ChoiceType::class, [
                'label' => 'Rôle(s)',
                'choices' => [
                    'Utilisateur — consultation' => 'ROLE_USER',
                    'Gestionnaire d’atelier' => 'ROLE_GESTIONNAIRE_ATELIER',
                    'Administrateur' => 'ROLE_ADMIN',
                ],
                'multiple' => true,
                'expanded' => false,
                'attr' => ['size' => 3],
            ])
            ->add('actif', null, ['label' => 'Compte actif'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
            'password_required' => true,
        ]);
        $resolver->setAllowedTypes('password_required', 'bool');
    }
}
