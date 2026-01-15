<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115175543 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE housing_photo (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, image LONGTEXT NOT NULL, housing_id INT NOT NULL, INDEX IDX_C7B442D8AD5873E3 (housing_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE housing_photo ADD CONSTRAINT FK_C7B442D8AD5873E3 FOREIGN KEY (housing_id) REFERENCES housing (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE housing_photo DROP FOREIGN KEY FK_C7B442D8AD5873E3');
        $this->addSql('DROP TABLE housing_photo');
    }
}
