<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251006124648 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE eleve (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, date_naissance DATE NOT NULL, mineur TINYINT(1) NOT NULL, adresse_principale VARCHAR(255) NOT NULL, cycle_musical VARCHAR(50) DEFAULT NULL, telephone_portable VARCHAR(20) DEFAULT NULL, telephone_domicile VARCHAR(20) DEFAULT NULL, telephone_professionnel VARCHAR(20) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE inscription (id INT AUTO_INCREMENT NOT NULL, eleve_id INT NOT NULL, annee_scolaire VARCHAR(20) NOT NULL, date_inscription DATETIME NOT NULL, statut VARCHAR(20) NOT NULL, numero_contrat_assurance VARCHAR(255) DEFAULT NULL, coefficient_familial VARCHAR(20) NOT NULL, discipline_souhaitee VARCHAR(255) DEFAULT NULL, type_cours LONGTEXT DEFAULT NULL, observations LONGTEXT DEFAULT NULL, date_creation DATETIME NOT NULL, INDEX IDX_5E90F6D6A6CC7B2 (eleve_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE lien_eleve_representant (id INT AUTO_INCREMENT NOT NULL, eleve_id INT NOT NULL, representant_id INT NOT NULL, type_responsable VARCHAR(50) NOT NULL, est_principal TINYINT(1) NOT NULL, date_creation DATETIME NOT NULL, INDEX IDX_305E386A6CC7B2 (eleve_id), INDEX IDX_305E3866C4A52F0 (representant_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT FK_5E90F6D6A6CC7B2 FOREIGN KEY (eleve_id) REFERENCES eleve (id)');
        $this->addSql('ALTER TABLE lien_eleve_representant ADD CONSTRAINT FK_305E386A6CC7B2 FOREIGN KEY (eleve_id) REFERENCES eleve (id)');
        $this->addSql('ALTER TABLE lien_eleve_representant ADD CONSTRAINT FK_305E3866C4A52F0 FOREIGN KEY (representant_id) REFERENCES responsable_legal (id)');
        $this->addSql('ALTER TABLE eleves_responsable_legal DROP FOREIGN KEY FK_B5D1604F46135043');
        $this->addSql('ALTER TABLE eleves_responsable_legal DROP FOREIGN KEY FK_B5D1604FC2140342');
        $this->addSql('DROP TABLE eleves_responsable_legal');
        $this->addSql('DROP TABLE eleves');
        $this->addSql('ALTER TABLE responsable_legal ADD telephone_portable VARCHAR(20) NOT NULL, ADD telephone_professionnel VARCHAR(20) DEFAULT NULL, DROP adresse, DROP telephone');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE eleves_responsable_legal (eleves_id INT NOT NULL, responsable_legal_id INT NOT NULL, INDEX IDX_B5D1604FC2140342 (eleves_id), INDEX IDX_B5D1604F46135043 (responsable_legal_id), PRIMARY KEY(eleves_id, responsable_legal_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE eleves (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, prenom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, date_naissance DATE NOT NULL, adresse VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, telephone INT NOT NULL, telephone_domicile INT DEFAULT NULL, telephone_professionnel INT DEFAULT NULL, mineur TINYINT(1) NOT NULL, cours VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, cycle_musical INT NOT NULL, coeff_famiial DOUBLE PRECISION NOT NULL, numero_assurance VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE eleves_responsable_legal ADD CONSTRAINT FK_B5D1604F46135043 FOREIGN KEY (responsable_legal_id) REFERENCES responsable_legal (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE eleves_responsable_legal ADD CONSTRAINT FK_B5D1604FC2140342 FOREIGN KEY (eleves_id) REFERENCES eleves (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY FK_5E90F6D6A6CC7B2');
        $this->addSql('ALTER TABLE lien_eleve_representant DROP FOREIGN KEY FK_305E386A6CC7B2');
        $this->addSql('ALTER TABLE lien_eleve_representant DROP FOREIGN KEY FK_305E3866C4A52F0');
        $this->addSql('DROP TABLE eleve');
        $this->addSql('DROP TABLE inscription');
        $this->addSql('DROP TABLE lien_eleve_representant');
        $this->addSql('ALTER TABLE responsable_legal ADD adresse VARCHAR(255) NOT NULL, ADD telephone INT NOT NULL, DROP telephone_portable, DROP telephone_professionnel');
    }
}
