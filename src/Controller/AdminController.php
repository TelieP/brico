<?php

namespace App\Controller;

use App\Repository\ChantierRepository;
use App\Repository\MouvementRepository;
use App\Repository\OutilRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(
        OutilRepository $outilRepository,
        ChantierRepository $chantierRepository,
        MouvementRepository $mouvementRepository,
        UtilisateurRepository $utilisateurRepository
    ): Response {
        return $this->render('admin/index.html.twig', [
            'total_outils' => $outilRepository->count([]),
            'total_chantiers' => $chantierRepository->count([]),
            'total_mouvements' => $mouvementRepository->count([]),
            'total_utilisateurs' => $utilisateurRepository->count([]),
        ]);
    }
}
