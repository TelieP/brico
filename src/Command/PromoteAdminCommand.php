<?php

namespace App\Command;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:user:promote-admin',
    description: 'Accorde le rôle administrateur à un compte existant.'
)]
final class PromoteAdminCommand extends Command
{
    public function __construct(
        private readonly UtilisateurRepository $utilisateurRepository,
        private readonly EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'Adresse e-mail du compte à promouvoir');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $utilisateur = $this->utilisateurRepository->findOneBy([
            'email' => $input->getArgument('email'),
        ]);

        if (!$utilisateur) {
            $output->writeln('<error>Aucun compte ne correspond à cette adresse e-mail.</error>');

            return Command::FAILURE;
        }

        $roles = $utilisateur->getRoles();
        $roles[] = 'ROLE_ADMIN';
        $utilisateur->setRoles(array_values(array_unique($roles)));
        $this->entityManager->flush();

        $output->writeln(sprintf('<info>Le compte %s est maintenant administrateur.</info>', $utilisateur->getUserIdentifier()));

        return Command::SUCCESS;
    }
}
