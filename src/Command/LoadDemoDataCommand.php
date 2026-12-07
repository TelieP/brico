<?php

namespace App\Command;

use App\Entity\CategorieOutil;
use App\Entity\Chantier;
use App\Entity\Mouvement;
use App\Entity\Outil;
use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:demo:load',
    description: 'Crée des comptes et des données de démonstration sans modifier les données existantes.'
)]
final class LoadDemoDataCommand extends Command
{
    private const DEMO_PASSWORD = 'BricoDemo2026!';

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UtilisateurRepository $utilisateurRepository,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly string $environment
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if ($this->environment === 'prod') {
            $output->writeln('<error>Les données de démonstration ne peuvent pas être chargées en production.</error>');

            return Command::FAILURE;
        }

        $accountDefinitions = [
            'admin.demo@brico-stock.local' => [
                'nom' => 'Administrateur',
                'prenom' => 'Démo',
                'fonction' => 'Administrateur',
                'role' => 'ROLE_ADMIN',
            ],
            'gestionnaire.demo@brico-stock.local' => [
                'nom' => 'Martin',
                'prenom' => 'Camille',
                'fonction' => 'Gestionnaire d’atelier',
                'role' => 'ROLE_GESTIONNAIRE_ATELIER',
            ],
            'equipe.demo@brico-stock.local' => [
                'nom' => 'Bernard',
                'prenom' => 'Alex',
                'fonction' => 'Membre de l’équipe',
                'role' => 'ROLE_USER',
            ],
        ];

        $accounts = [];
        $newAccounts = [];

        foreach ($accountDefinitions as $email => $definition) {
            $existing = $this->utilisateurRepository->findOneBy(['email' => $email]);
            if ($existing && !in_array($definition['role'], $existing->getRoles(), true)) {
                $output->writeln(sprintf(
                    '<error>Le compte %s existe déjà sans le rôle %s. Il n’a pas été modifié.</error>',
                    $email,
                    $definition['role']
                ));

                return Command::FAILURE;
            }

            if ($existing && !$existing->isActif()) {
                $output->writeln(sprintf(
                    '<error>Le compte %s existe déjà et est désactivé. Il n’a pas été modifié.</error>',
                    $email
                ));

                return Command::FAILURE;
            }
        }

        $this->entityManager->wrapInTransaction(function () use ($accountDefinitions, &$accounts, &$newAccounts): void {
            foreach ($accountDefinitions as $email => $definition) {
                $utilisateur = $this->utilisateurRepository->findOneBy(['email' => $email]);

                if ($utilisateur === null) {
                    $utilisateur = (new Utilisateur())
                        ->setEmail($email)
                        ->setNom($definition['nom'])
                        ->setPrenom($definition['prenom'])
                        ->setFonction($definition['fonction'])
                        ->setActif(true)
                        ->setRoles([$definition['role']]);
                    $utilisateur->setPassword($this->passwordHasher->hashPassword($utilisateur, self::DEMO_PASSWORD));

                    $this->entityManager->persist($utilisateur);
                    $newAccounts[] = $email;
                }

                $accounts[$email] = $utilisateur;
            }

            $categories = [];
            foreach ([
                'PERCUSSION' => 'Perceuses, visseuses et outils de perçage.',
                'MESURE' => 'Outils de mesure et de contrôle.',
                'COUPE' => 'Scies et outils de coupe.',
            ] as $code => $description) {
                $categorie = $this->entityManager->getRepository(CategorieOutil::class)->findOneBy(['code' => $code]);
                if ($categorie === null) {
                    $categorie = (new CategorieOutil())
                        ->setCode($code)
                        ->setDescription($description);
                    $this->entityManager->persist($categorie);
                }
                $categories[$code] = $categorie;
            }

            $tools = [];
            foreach ([
                'DEMO-OUTIL-001' => ['marque' => 'Bosch', 'modele' => 'GSB 18V-55', 'categorie' => 'PERCUSSION'],
                'DEMO-OUTIL-002' => ['marque' => 'Makita', 'modele' => 'DDF484', 'categorie' => 'PERCUSSION'],
                'DEMO-OUTIL-003' => ['marque' => 'Stanley', 'modele' => 'FatMax 5 m', 'categorie' => 'MESURE'],
                'DEMO-OUTIL-004' => ['marque' => 'DeWalt', 'modele' => 'DWE305', 'categorie' => 'COUPE'],
            ] as $barcode => $definition) {
                $outil = $this->entityManager->getRepository(Outil::class)->findOneBy(['codeBarre' => $barcode]);
                if ($outil === null) {
                    $outil = (new Outil())
                        ->setCodeBarre($barcode)
                        ->setMarque($definition['marque'])
                        ->setModele($definition['modele'])
                        ->setCategorie($categories[$definition['categorie']]);
                    $this->entityManager->persist($outil);
                }
                $tools[$barcode] = $outil;
            }

            $sites = [];
            foreach ([
                'DEMO-CHANTIER-001' => ['chef' => 'Camille Martin', 'client' => 'École des Tilleuls'],
                'DEMO-CHANTIER-002' => ['chef' => 'Sofia Laurent', 'client' => 'Atelier partagé du Centre'],
            ] as $code => $definition) {
                $chantier = $this->entityManager->getRepository(Chantier::class)->findOneBy(['codeChantier' => $code]);
                if ($chantier === null) {
                    $chantier = (new Chantier())
                        ->setCodeChantier($code)
                        ->setChefDeChantier($definition['chef'])
                        ->setClient($definition['client']);
                    $this->entityManager->persist($chantier);
                }
                $sites[$code] = $chantier;
            }

            $movements = [
                'DEMO-MOUVEMENT-001' => [
                    'outil' => 'DEMO-OUTIL-001',
                    'chantier' => 'DEMO-CHANTIER-001',
                    'email' => 'equipe.demo@brico-stock.local',
                    'status' => 'En cours',
                    'daysAgo' => 1,
                ],
                'DEMO-MOUVEMENT-002' => [
                    'outil' => 'DEMO-OUTIL-003',
                    'chantier' => 'DEMO-CHANTIER-001',
                    'email' => 'gestionnaire.demo@brico-stock.local',
                    'status' => 'Retourné',
                    'daysAgo' => 3,
                ],
                'DEMO-MOUVEMENT-003' => [
                    'outil' => 'DEMO-OUTIL-004',
                    'chantier' => 'DEMO-CHANTIER-002',
                    'email' => 'equipe.demo@brico-stock.local',
                    'status' => 'En cours',
                    'daysAgo' => 0,
                ],
            ];

            foreach ($movements as $reference => $definition) {
                $mouvement = $this->entityManager->getRepository(Mouvement::class)
                    ->createQueryBuilder('m')
                    ->where('m.commentaireSortie LIKE :reference')
                    ->setParameter('reference', $reference.'%')
                    ->getQuery()
                    ->getOneOrNullResult();
                if ($mouvement !== null) {
                    continue;
                }

                $dateEmprunt = new \DateTime(sprintf('-%d days', $definition['daysAgo']));
                $mouvement = (new Mouvement())
                    ->setCommentaireSortie($reference.' — Sortie de démonstration')
                    ->setStatutMouvement($definition['status'])
                    ->setDateEmprunt($dateEmprunt)
                    ->setOutil($tools[$definition['outil']])
                    ->setChantier($sites[$definition['chantier']])
                    ->setUtilisateur($accounts[$definition['email']]);

                if ($definition['status'] === 'Retourné') {
                    $mouvement
                        ->setCommentaireRetour('Matériel rendu en bon état.')
                        ->setDateRetourEffective(new \DateTime('-2 days'));
                } else {
                    $tools[$definition['outil']]->setStatut(Outil::STATUT_EMPRUNTE);
                }

                $this->entityManager->persist($mouvement);
            }
        });

        $output->writeln('<info>Données de démonstration chargées. Aucun enregistrement existant n’a été remplacé.</info>');
        $output->writeln(sprintf(
            'Comptes prêts : %d | nouveaux comptes : %d | outils : 4 | chantiers : 2 | mouvements : 3',
            count($accounts),
            count($newAccounts)
        ));

        if ($newAccounts !== []) {
            $output->writeln('');
            $output->writeln('<comment>Identifiants des comptes créés (à utiliser uniquement en développement) :</comment>');
            foreach ($newAccounts as $email) {
                $output->writeln(sprintf('  %s / %s', $email, self::DEMO_PASSWORD));
            }
        } else {
            $output->writeln('<comment>Les comptes de démonstration existaient déjà : leurs mots de passe n’ont pas été modifiés.</comment>');
        }

        return Command::SUCCESS;
    }
}
