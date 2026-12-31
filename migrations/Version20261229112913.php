<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261229112913 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE candidature (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, nom_candidat VARCHAR(150) NOT NULL, email_candidat VARCHAR(180) NOT NULL, date_candidature DATE NOT NULL, statut VARCHAR(20) NOT NULL, offre_stage_id INT NOT NULL, UNIQUE INDEX UNIQ_E33BD3B861D3AB38195A2A28 (email_candidat, offre_stage_id), INDEX IDX_E33BD3B8195A2A28 (offre_stage_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE entreprise (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, nom VARCHAR(150) NOT NULL, ville VARCHAR(100) NOT NULL, secteur VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, UNIQUE INDEX UNIQ_D19FA606C6E55B543C3D9C3 (nom, ville), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE offre_stage (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, titre VARCHAR(200) NOT NULL, description LONGTEXT NOT NULL, duree_mois INT NOT NULL, lieu VARCHAR(150) NOT NULL, date_limite DATE NOT NULL, entreprise_id INT NOT NULL, INDEX IDX_955674F2A4AEAFEA (entreprise_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE candidature ADD CONSTRAINT FK_E33BD3B8195A2A28 FOREIGN KEY (offre_stage_id) REFERENCES offre_stage (id)');
        $this->addSql('ALTER TABLE offre_stage ADD CONSTRAINT FK_955674F2A4AEAFEA FOREIGN KEY (entreprise_id) REFERENCES entreprise (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE candidature DROP FOREIGN KEY FK_E33BD3B8195A2A28');
        $this->addSql('ALTER TABLE offre_stage DROP FOREIGN KEY FK_955674F2A4AEAFEA');
        $this->addSql('DROP TABLE candidature');
        $this->addSql('DROP TABLE entreprise');
        $this->addSql('DROP TABLE offre_stage');
    }
}
