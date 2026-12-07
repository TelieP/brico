<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260922174936 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie_outil ADD code VARCHAR(50) DEFAULT NULL, ADD description LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE chantier ADD code_chantier VARCHAR(255) NOT NULL, ADD chef_de_chantier VARCHAR(255) NOT NULL, ADD client VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE mouvement ADD commentaire_sortie LONGTEXT DEFAULT NULL, ADD commentaire_retour LONGTEXT DEFAULT NULL, ADD statut_mouvement VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE outil ADD marque VARCHAR(255) DEFAULT NULL, ADD modele VARCHAR(255) DEFAULT NULL, ADD code_barre VARCHAR(255) DEFAULT NULL, ADD photo VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE utilisateur ADD fonction VARCHAR(255) DEFAULT NULL, ADD actif TINYINT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie_outil DROP code, DROP description');
        $this->addSql('ALTER TABLE chantier DROP code_chantier, DROP chef_de_chantier, DROP client');
        $this->addSql('ALTER TABLE mouvement DROP commentaire_sortie, DROP commentaire_retour, DROP statut_mouvement');
        $this->addSql('ALTER TABLE outil DROP marque, DROP modele, DROP code_barre, DROP photo');
        $this->addSql('ALTER TABLE utilisateur DROP fonction, DROP actif');
    }
}
