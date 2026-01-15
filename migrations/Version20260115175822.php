<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115175822 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE housing (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, city VARCHAR(150) NOT NULL, address VARCHAR(255) NOT NULL, cp VARCHAR(5) DEFAULT NULL, rent INT NOT NULL, type VARCHAR(80) NOT NULL, max_coloc INT NOT NULL, available_from DATE NOT NULL, available_to DATE DEFAULT NULL, description LONGTEXT DEFAULT NULL, amenities JSON DEFAULT NULL, owner_id INT DEFAULT NULL, INDEX IDX_FB8142C37E3C61F9 (owner_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE photo_espace (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, img LONGBLOB NOT NULL, img_type VARCHAR(10) NOT NULL, espace_id INT DEFAULT NULL, INDEX IDX_53147E45B6885C6C (espace_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE housing ADD CONSTRAINT FK_FB8142C37E3C61F9 FOREIGN KEY (owner_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE photo_espace ADD CONSTRAINT FK_53147E45B6885C6C FOREIGN KEY (espace_id) REFERENCES espace (id)');
        $this->addSql('ALTER TABLE espace ADD titre_esp VARCHAR(255) NOT NULL, ADD date_publi_esp DATETIME NOT NULL, ADD surface DOUBLE PRECISION NOT NULL, ADD desc_esp VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles JSON NOT NULL');
        $this->addSql('DROP INDEX IDX_75EA56E0FB7336F0 ON messenger_messages');
        $this->addSql('DROP INDEX IDX_75EA56E016BA31DB ON messenger_messages');
        $this->addSql('DROP INDEX IDX_75EA56E0E3BD61CE ON messenger_messages');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE housing DROP FOREIGN KEY FK_FB8142C37E3C61F9');
        $this->addSql('ALTER TABLE photo_espace DROP FOREIGN KEY FK_53147E45B6885C6C');
        $this->addSql('DROP TABLE housing');
        $this->addSql('DROP TABLE photo_espace');
        $this->addSql('ALTER TABLE espace DROP titre_esp, DROP date_publi_esp, DROP surface, DROP desc_esp');
        $this->addSql('DROP INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
    }
}
