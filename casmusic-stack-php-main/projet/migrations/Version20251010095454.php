<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251010095454 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription ADD responsable_legal_id INT DEFAULT NULL, DROP representant_legal');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT FK_5E90F6D646135043 FOREIGN KEY (responsable_legal_id) REFERENCES responsable_legal (id)');
        $this->addSql('CREATE INDEX IDX_5E90F6D646135043 ON inscription (responsable_legal_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY FK_5E90F6D646135043');
        $this->addSql('DROP INDEX IDX_5E90F6D646135043 ON inscription');
        $this->addSql('ALTER TABLE inscription ADD representant_legal VARCHAR(255) DEFAULT NULL, DROP responsable_legal_id');
    }
}
