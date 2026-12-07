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

#[IsGranted('ROLE_USER')]
class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        OutilRepository $outilRepo,
        ChantierRepository $chantierRepo,
        MouvementRepository $mouvementRepo
    ): Response {
        return $this->render('home/index.html.twig', [
            'total_outils' => $outilRepo->count([]),
            'total_chantiers' => $chantierRepo->count([]),
            'total_mouvements' => $mouvementRepo->count([]),
        ]);
    }
}