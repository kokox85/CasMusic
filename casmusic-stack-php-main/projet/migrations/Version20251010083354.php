<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251010083354 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE eleve (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, date_naissance DATE NOT NULL, mineur TINYINT(1) NOT NULL, adresse_principale VARCHAR(255) NOT NULL, cycle_musical VARCHAR(50) DEFAULT NULL, telephone_portable VARCHAR(20) DEFAULT NULL, telephone_domicile VARCHAR(20) DEFAULT NULL, telephone_professionnel VARCHAR(20) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE enseignement (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE inscription (id INT AUTO_INCREMENT NOT NULL, eleve_id INT NOT NULL, annee_scolaire VARCHAR(20) NOT NULL, date_inscription DATETIME NOT NULL, statut VARCHAR(20) NOT NULL, numero_contrat_assurance VARCHAR(255) DEFAULT NULL, coefficient_familial VARCHAR(20) NOT NULL, discipline_souhaitee VARCHAR(255) DEFAULT NULL, type_cours LONGTEXT DEFAULT NULL, observations LONGTEXT DEFAULT NULL, date_creation DATETIME NOT NULL, INDEX IDX_5E90F6D6A6CC7B2 (eleve_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE lien_eleve_representant (id INT AUTO_INCREMENT NOT NULL, eleve_id INT NOT NULL, representant_id INT NOT NULL, type_responsable VARCHAR(50) NOT NULL, est_principal TINYINT(1) NOT NULL, date_creation DATETIME NOT NULL, INDEX IDX_305E386A6CC7B2 (eleve_id), INDEX IDX_305E3866C4A52F0 (representant_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE responsable_legal (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, telephone_portable VARCHAR(20) NOT NULL, telephone_professionnel VARCHAR(20) DEFAULT NULL, email VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT FK_5E90F6D6A6CC7B2 FOREIGN KEY (eleve_id) REFERENCES eleve (id)');
        $this->addSql('ALTER TABLE lien_eleve_representant ADD CONSTRAINT FK_305E386A6CC7B2 FOREIGN KEY (eleve_id) REFERENCES eleve (id)');
        $this->addSql('ALTER TABLE lien_eleve_representant ADD CONSTRAINT FK_305E3866C4A52F0 FOREIGN KEY (representant_id) REFERENCES responsable_legal (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY FK_5E90F6D6A6CC7B2');
        $this->addSql('ALTER TABLE lien_eleve_representant DROP FOREIGN KEY FK_305E386A6CC7B2');
        $this->addSql('ALTER TABLE lien_eleve_representant DROP FOREIGN KEY FK_305E3866C4A52F0');
        $this->addSql('DROP TABLE eleve');
        $this->addSql('DROP TABLE enseignement');
        $this->addSql('DROP TABLE inscription');
        $this->addSql('DROP TABLE lien_eleve_representant');
        $this->addSql('DROP TABLE responsable_legal');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
