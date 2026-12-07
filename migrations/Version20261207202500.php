<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261207202500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute le statut des outils et des codes-barres uniques.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE outil ADD statut VARCHAR(20) DEFAULT 'En stock' NOT NULL");
        $this->addSql("UPDATE outil SET code_barre = CONCAT('OUTIL-', LPAD(id, 6, '0')) WHERE code_barre IS NULL OR TRIM(code_barre) = ''");
        $this->addSql("UPDATE outil SET statut = 'Emprunté' WHERE id IN (SELECT outil_id FROM mouvement WHERE statut_mouvement = 'En cours' AND date_retour_effective IS NULL AND outil_id IS NOT NULL)");
        $this->addSql('CREATE UNIQUE INDEX UNIQ_OUTIL_CODE_BARRE ON outil (code_barre)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_OUTIL_CODE_BARRE ON outil');
        $this->addSql('ALTER TABLE outil DROP statut');
    }
}
