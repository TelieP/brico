<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260922180019 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE mouvement ADD outil_id INT DEFAULT NULL, ADD utilisateur_id INT DEFAULT NULL, ADD chantier_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE mouvement ADD CONSTRAINT FK_5B51FC3E3ED89C80 FOREIGN KEY (outil_id) REFERENCES outil (id)');
        $this->addSql('ALTER TABLE mouvement ADD CONSTRAINT FK_5B51FC3EFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE mouvement ADD CONSTRAINT FK_5B51FC3ED0C0049D FOREIGN KEY (chantier_id) REFERENCES chantier (id)');
        $this->addSql('CREATE INDEX IDX_5B51FC3E3ED89C80 ON mouvement (outil_id)');
        $this->addSql('CREATE INDEX IDX_5B51FC3EFB88E14F ON mouvement (utilisateur_id)');
        $this->addSql('CREATE INDEX IDX_5B51FC3ED0C0049D ON mouvement (chantier_id)');
        $this->addSql('ALTER TABLE outil ADD categorie_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE outil ADD CONSTRAINT FK_22627A3EBCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie_outil (id)');
        $this->addSql('CREATE INDEX IDX_22627A3EBCF5E72D ON outil (categorie_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE mouvement DROP FOREIGN KEY FK_5B51FC3E3ED89C80');
        $this->addSql('ALTER TABLE mouvement DROP FOREIGN KEY FK_5B51FC3EFB88E14F');
        $this->addSql('ALTER TABLE mouvement DROP FOREIGN KEY FK_5B51FC3ED0C0049D');
        $this->addSql('DROP INDEX IDX_5B51FC3E3ED89C80 ON mouvement');
        $this->addSql('DROP INDEX IDX_5B51FC3EFB88E14F ON mouvement');
        $this->addSql('DROP INDEX IDX_5B51FC3ED0C0049D ON mouvement');
        $this->addSql('ALTER TABLE mouvement DROP outil_id, DROP utilisateur_id, DROP chantier_id');
        $this->addSql('ALTER TABLE outil DROP FOREIGN KEY FK_22627A3EBCF5E72D');
        $this->addSql('DROP INDEX IDX_22627A3EBCF5E72D ON outil');
        $this->addSql('ALTER TABLE outil DROP categorie_id');
    }
}
