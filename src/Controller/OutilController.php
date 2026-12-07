<?php

namespace App\Controller;

use App\Entity\Outil;
use App\Form\OutilType;
use App\Repository\OutilRepository;
use Doctrine\ORM\EntityManagerInterface;
use Picqer\Barcode\BarcodeGenerator;
use Picqer\Barcode\BarcodeGeneratorSVG;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/outil')]
#[IsGranted('ROLE_USER')]
final class OutilController extends AbstractController
{
    #[Route(name: 'app_outil_index', methods: ['GET'])]
    public function index(OutilRepository $outilRepository): Response
    {
        return $this->render('outil/index.html.twig', [
            'outils' => $outilRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_outil_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE_ATELIER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $outil = new Outil();
        $form = $this->createForm(OutilType::class, $outil);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->wrapInTransaction(function () use ($entityManager, $outil): void {
                $entityManager->persist($outil);
                $entityManager->flush();

                $id = $outil->getId();
                if ($id === null) {
                    throw new \LogicException('Un identifiant doit être attribué avant de générer le code-barres.');
                }

                $outil->setCodeBarre(sprintf('OUTIL-%06d', $id));
            });

            return $this->redirectToRoute('app_outil_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('outil/new.html.twig', [
            'outil' => $outil,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_outil_show', methods: ['GET'])]
    public function show(Outil $outil): Response
    {
        $barcodeSvg = $outil->getCodeBarre() === null
            ? null
            : (new BarcodeGeneratorSVG())->getBarcode(
                $outil->getCodeBarre(),
                BarcodeGenerator::TYPE_CODE_128,
                2,
                60
            );

        return $this->render('outil/show.html.twig', [
            'outil' => $outil,
            'barcodeSvg' => $barcodeSvg,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_outil_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE_ATELIER')]
    public function edit(Request $request, Outil $outil, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(OutilType::class, $outil);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_outil_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('outil/edit.html.twig', [
            'outil' => $outil,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_outil_delete', methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE_ATELIER')]
    public function delete(Request $request, Outil $outil, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$outil->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($outil);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_outil_index', [], Response::HTTP_SEE_OTHER);
    }
}
