<?php

namespace App\Controller;

use App\Repository\ChantierRepository;
use App\Repository\OutilRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        OutilRepository $outilRepo,
        UtilisateurRepository $utilisateurRepo,
        ChantierRepository $chantierRepo
    ): Response {
        return $this->render('home/index.html.twig', [
            'total_outils' => $outilRepo->count([]),
            'total_utilisateurs' => $utilisateurRepo->count([]),
            'total_chantiers' => $chantierRepo->count([]),
        ]);
    }
}