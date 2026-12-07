<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\AdminSetupType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class InstallationController extends AbstractController
{
    #[Route('/installation', name: 'app_install', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        UtilisateurRepository $utilisateurRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        if ($utilisateurRepository->count([]) > 0) {
            throw $this->createNotFoundException();
        }

        $utilisateur = (new Utilisateur())
            ->setRoles(['ROLE_ADMIN'])
            ->setActif(true);
        $form = $this->createForm(AdminSetupType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $utilisateur->setPassword($passwordHasher->hashPassword(
                $utilisateur,
                $form->get('plainPassword')->getData()
            ));

            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', 'Compte administrateur créé. Vous pouvez maintenant vous connecter.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/install.html.twig', [
            'form' => $form,
            'installation_available' => true,
        ]);
    }
}
