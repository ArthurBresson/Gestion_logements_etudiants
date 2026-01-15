<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115122756 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE photo_espace (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, img LONGBLOB NOT NULL, img_type VARCHAR(10) NOT NULL, espace_id INT DEFAULT NULL, INDEX IDX_53147E45B6885C6C (espace_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE photo_espace ADD CONSTRAINT FK_53147E45B6885C6C FOREIGN KEY (espace_id) REFERENCES espace (id)');
        $this->addSql('ALTER TABLE housing ADD cp VARCHAR(5) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE photo_espace DROP FOREIGN KEY FK_53147E45B6885C6C');
        $this->addSql('DROP TABLE photo_espace');
        $this->addSql('ALTER TABLE housing DROP cp');
    }
}
