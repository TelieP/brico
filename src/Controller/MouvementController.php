<?php

namespace App\Controller;

use App\Entity\Mouvement;
use App\Entity\Outil;
use App\Entity\Utilisateur;
use App\Form\MouvementScanType;
use App\Form\MouvementType;
use App\Repository\MouvementRepository;
use App\Repository\OutilRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/mouvement')]
#[IsGranted('ROLE_USER')]
final class MouvementController extends AbstractController
{
    #[Route(name: 'app_mouvement_index', methods: ['GET'])]
    public function index(MouvementRepository $mouvementRepository): Response
    {
        return $this->render('mouvement/index.html.twig', [
            'mouvements' => $mouvementRepository->findBy([], ['dateEmprunt' => 'DESC', 'id' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'app_mouvement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, OutilRepository $outilRepository): Response
    {
        $form = $this->createForm(MouvementScanType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $utilisateur = $this->getUser();
            if (!$utilisateur instanceof Utilisateur) {
                throw $this->createAccessDeniedException('Un compte utilisateur est nécessaire pour enregistrer un mouvement.');
            }

            $codeBarre = trim((string) $form->get('codeBarre')->getData());
            $operation = (string) $form->get('operation')->getData();
            $outil = $outilRepository->findOneBy(['codeBarre' => $codeBarre]);

            if ($outil === null) {
                $form->get('codeBarre')->addError(new FormError('Aucun outil ne correspond à ce code-barres.'));
            } else {
                $statutAttendu = $operation === Mouvement::TYPE_SORTIE
                    ? Outil::STATUT_EN_STOCK
                    : Outil::STATUT_EMPRUNTE;
                $nouveauStatut = $operation === Mouvement::TYPE_SORTIE
                    ? Outil::STATUT_EMPRUNTE
                    : Outil::STATUT_EN_STOCK;

                if ($outil->getStatut() !== $statutAttendu) {
                    $message = $operation === Mouvement::TYPE_SORTIE
                        ? 'Cet outil est déjà emprunté.'
                        : 'Cet outil est déjà en stock.';
                    $form->get('codeBarre')->addError(new FormError($message));
                } else {
                    $dateMouvement = new \DateTime();
                    $mouvement = (new Mouvement())
                        ->setOutil($outil)
                        ->setUtilisateur($utilisateur)
                        ->setStatutMouvement($operation)
                        ->setDateEmprunt($dateMouvement)
                        ->setDateRetourEffective($operation === Mouvement::TYPE_ENTREE ? $dateMouvement : null);

                    $transitionEffectuee = $entityManager->wrapInTransaction(function () use (
                        $entityManager,
                        $outil,
                        $mouvement,
                        $statutAttendu,
                        $nouveauStatut
                    ): bool {
                        $outilsModifies = $entityManager->createQuery(
                            'UPDATE App\Entity\Outil o SET o.statut = :nouveauStatut WHERE o.id = :id AND o.statut = :statutAttendu'
                        )->execute([
                            'nouveauStatut' => $nouveauStatut,
                            'id' => $outil->getId(),
                            'statutAttendu' => $statutAttendu,
                        ]);

                        if ($outilsModifies !== 1) {
                            return false;
                        }

                        $outil->setStatut($nouveauStatut);
                        $entityManager->persist($mouvement);

                        return true;
                    });

                    if (!$transitionEffectuee) {
                        $entityManager->refresh($outil);
                        $form->get('codeBarre')->addError(new FormError(
                            'Le statut de cet outil vient de changer. Vérifiez son statut puis recommencez.'
                        ));
                    } else {
                        $libelleOutil = trim(sprintf(
                            '%s %s',
                            $outil->getMarque() ?? 'Outil',
                            $outil->getModele() ?? ''
                        ));
                        $this->addFlash('success', sprintf(
                            '%s pour %s (%s).',
                            $operation === Mouvement::TYPE_SORTIE ? 'Sortie enregistrée' : 'Retour enregistré',
                            $libelleOutil,
                            $outil->getCodeBarre()
                        ));

                        return $this->redirectToRoute('app_mouvement_new', [], Response::HTTP_SEE_OTHER);
                    }
                }
            }
        }

        return $this->render('mouvement/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_mouvement_show', methods: ['GET'])]
    public function show(Mouvement $mouvement): Response
    {
        return $this->render('mouvement/show.html.twig', [
            'mouvement' => $mouvement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_mouvement_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE_ATELIER')]
    public function edit(
        Request $request,
        Mouvement $mouvement,
        EntityManagerInterface $entityManager,
        MouvementRepository $mouvementRepository
    ): Response
    {
        $ancienOutil = $mouvement->getOutil();
        $form = $this->createForm(MouvementType::class, $mouvement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->synchroniserStatutOutil($ancienOutil, $mouvementRepository);
            if ($mouvement->getOutil() !== $ancienOutil) {
                $this->synchroniserStatutOutil($mouvement->getOutil(), $mouvementRepository);
            }
            $entityManager->flush();

            return $this->redirectToRoute('app_mouvement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('mouvement/edit.html.twig', [
            'mouvement' => $mouvement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_mouvement_delete', methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE_ATELIER')]
    public function delete(
        Request $request,
        Mouvement $mouvement,
        EntityManagerInterface $entityManager,
        MouvementRepository $mouvementRepository
    ): Response
    {
        if ($this->isCsrfTokenValid('delete'.$mouvement->getId(), $request->getPayload()->getString('_token'))) {
            $outil = $mouvement->getOutil();
            $entityManager->remove($mouvement);
            $entityManager->flush();

            $this->synchroniserStatutOutil($outil, $mouvementRepository);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_mouvement_index', [], Response::HTTP_SEE_OTHER);
    }

    private function synchroniserStatutOutil(?Outil $outil, MouvementRepository $mouvementRepository): void
    {
        if ($outil === null) {
            return;
        }

        $dernierMouvement = $mouvementRepository->findLatestForTool($outil);
        $statut = match ($dernierMouvement?->getStatutMouvement()) {
            Mouvement::TYPE_SORTIE, 'En cours' => Outil::STATUT_EMPRUNTE,
            Mouvement::TYPE_ENTREE, 'Retourné' => Outil::STATUT_EN_STOCK,
            null => Outil::STATUT_EN_STOCK,
            default => $outil->getStatut(),
        };

        $outil->setStatut($statut);
    }
}
